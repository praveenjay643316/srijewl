<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use App\Models\SchemeEnrollment;
use App\Models\SchemePayment;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchemeEnrollmentController extends Controller
{
    /**
     * Display all scheme enrollments with user details and payments
     */
    public function index()
    {
        $enrollments = SchemeEnrollment::with([
            'scheme.schemeType',
            'scheme.metal',
            'user',
            'payments' => function($query) {
                $query->orderBy('payment_month', 'asc');
            }
        ])
        ->orderBy('created_at', 'desc')
        ->paginate(10);
        
        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $schemes = Scheme::active()->get();
        $users = \App\Models\User::all();
        
        return view('admin.enrollments.create', compact('schemes', 'users'));
    }

    public function store(Request $request)
    {
        $scheme = Scheme::with('schemeType')->findOrFail($request->scheme_id);

        // Dynamic validation based on scheme type
        $rules = [
            'user_id' => 'required|exists:users,id',
            'scheme_id' => 'required|exists:schemes,id',
            'name' => 'required|string|max:100',
            'relationship_name' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'date_of_anniversary' => 'nullable|date',
            'phone' => 'required|string|max:20',
            'aadhar_number' => 'nullable|string|max:20',
            'pan_number' => 'nullable|string|max:20',
            'referral_number' => 'nullable|string|max:50',
            'gas_bill_photo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'live_photo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ];

        // Only require monthly_amount for non-DIGI_GOLD schemes
        if ($scheme->schemeType->code !== 'DIGI_GOLD') {
            $rules['monthly_amount'] = 'required|numeric|min:1';
        }

        $request->validate($rules);

        // Validate monthly amount range for non-DIGI_GOLD
        if ($scheme->schemeType->code !== 'DIGI_GOLD') {
            if ($request->monthly_amount < $scheme->min_amount || $request->monthly_amount > $scheme->max_amount) {
                return redirect()->back()
                    ->with('error', "Monthly amount must be between {$scheme->min_amount} and {$scheme->max_amount}")
                    ->withInput();
            }
        }

        // Check if already enrolled
        $exists = SchemeEnrollment::where('user_id', $request->user_id)
            ->where('scheme_id', $request->scheme_id)
            ->where('status', 'active')
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'User already enrolled in this scheme');
        }

        // Prepare enrollment data
        $enrollmentData = [
            'user_id' => $request->user_id,
            'scheme_id' => $request->scheme_id,
            'enrollment_date' => now(),
            'maturity_date' => ($scheme->schemeType->code === 'DIGI_GOLD')
                ? null
                : ($scheme->duration_months ? now()->addMonths($scheme->duration_months) : null),
            'months_completed' => 0,
            'status' => 'active',
            'is_active' => true,
            // Personal details
            'name' => $request->name,
            'relationship_name' => $request->relationship_name,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'date_of_anniversary' => $request->date_of_anniversary,
            'phone' => $request->phone,
            'aadhar_number' => $request->aadhar_number,
            'pan_number' => $request->pan_number,
            'referral_number' => $request->referral_number,
        ];

        // Add monthly_amount only for non-DIGI_GOLD schemes
        if ($scheme->schemeType->code !== 'DIGI_GOLD') {
            $enrollmentData['monthly_amount'] = $request->monthly_amount;
        }

        // Handle file uploads
        if ($request->hasFile('gas_bill_photo')) {
            $file = $request->file('gas_bill_photo');
            $fileName = time() . '_gas_bill_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/scheme_enrollments'), $fileName);
            $enrollmentData['gas_bill_photo'] = 'uploads/scheme_enrollments/' . $fileName;
        }

        if ($request->hasFile('live_photo')) {
            $file = $request->file('live_photo');
            $fileName = time() . '_live_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/scheme_enrollments'), $fileName);
            $enrollmentData['live_photo'] = 'uploads/scheme_enrollments/' . $fileName;
        }

        SchemeEnrollment::create($enrollmentData);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment created successfully');
    }

    public function edit($id)
    {
        $enrollment = SchemeEnrollment::with(['scheme', 'user'])->findOrFail($id);
        $schemes = Scheme::active()->get();
        $users = \App\Models\User::all();
        
        return view('admin.enrollments.edit', compact('enrollment', 'schemes', 'users'));
    }

    public function update(Request $request, $id)
    {
        $enrollment = SchemeEnrollment::findOrFail($id);
        
        $request->validate([
            'monthly_amount' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,completed,cancelled',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
        ]);

        $updateData = [
            'status' => $request->status,
            'is_active' => $request->status === 'active',
            'name' => $request->name,
            'relationship_name' => $request->relationship_name,
            'address' => $request->address,
            'date_of_birth' => $request->date_of_birth,
            'date_of_anniversary' => $request->date_of_anniversary,
            'phone' => $request->phone,
            'aadhar_number' => $request->aadhar_number,
            'pan_number' => $request->pan_number,
            'referral_number' => $request->referral_number,
        ];

        // Only update monthly_amount if provided (not for DIGI_GOLD)
        if ($request->filled('monthly_amount')) {
            $updateData['monthly_amount'] = $request->monthly_amount;
        }

        // Handle file uploads
        if ($request->hasFile('gas_bill_photo')) {
            $file = $request->file('gas_bill_photo');
            $fileName = time() . '_gas_bill_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/scheme_enrollments'), $fileName);
            $updateData['gas_bill_photo'] = 'uploads/scheme_enrollments/' . $fileName;
        }

        if ($request->hasFile('live_photo')) {
            $file = $request->file('live_photo');
            $fileName = time() . '_live_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/scheme_enrollments'), $fileName);
            $updateData['live_photo'] = 'uploads/scheme_enrollments/' . $fileName;
        }

        $enrollment->update($updateData);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment updated successfully');
    }

    public function destroy($id)
    {
        $enrollment = SchemeEnrollment::findOrFail($id);
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment deleted successfully');
    }

    /**
     * Show enrollment details with complete payment breakdown
     */
    public function show($id)
    {
        $enrollment = SchemeEnrollment::with([
            'scheme.schemeType',
            'scheme.metal',
            'user',
            'payments' => function($query) {
                $query->orderBy('payment_month', 'desc');
            }
        ])->findOrFail($id);

        return view('admin.enrollments.show', compact('enrollment'));
    }

    /**
     * Show payment form for manual payment entry
     */
    public function showPaymentForm($id)
    {
        $enrollment = SchemeEnrollment::with(['scheme.schemeType', 'scheme.metal', 'user'])
            ->findOrFail($id);

        return view('admin.enrollments.payment', compact('enrollment'));
    }

    /**
     * Process manual payment (Admin panel)
     */
    public function processPayment(Request $request, $id)
    {
        $enrollment = SchemeEnrollment::with(['scheme.schemeType', 'scheme.metal'])
            ->findOrFail($id);

        $scheme = $enrollment->scheme;
        $schemeType = $scheme->schemeType;

        // Dynamic validation based on scheme type
        $rules = [
            'payment_method' => 'required|in:Cash,Cheque,Online,UPI,Card',
            'transaction_id' => 'nullable|string|max:100',
        ];

        // For DIGI_GOLD, require payment_amount
        if ($schemeType->code === 'DIGI_GOLD') {
            $rules['payment_amount'] = 'required|numeric|min:1';
        }

        $request->validate($rules);

        // Determine payment amount
        $paidAmount = 0;
        if ($schemeType->code === 'DIGI_GOLD') {
            $paidAmount = $request->payment_amount;
            
            // Validate against min/max
            if ($paidAmount < $scheme->min_amount || $paidAmount > $scheme->max_amount) {
                return redirect()->back()
                    ->with('error', "Payment amount must be between {$scheme->min_amount} and {$scheme->max_amount}")
                    ->withInput();
            }
        } else {
            $paidAmount = $enrollment->monthly_amount;
        }

        DB::beginTransaction();
        try {
            $currentMonth = date('Y-m');
            //$currentMonth = date('Y-m', strtotime('+12 month'));
            
            if ($scheme->duration_months && 
            $enrollment->months_completed >= $scheme->duration_months) {
            return redirect()->back()
                ->with('error', 'Scheme duration completed. All ' . $scheme->duration_months . ' months have been paid.');
        }
        
            
            // Check if payment already exists for current month (only for non-multiple schemes)
            if (!$schemeType->allowsMultipleMonthly()) {
                $exists = SchemePayment::where('scheme_enrollment_id', $enrollment->id)
                    ->where('payment_month', $currentMonth)
                    ->where('payment_status', 'Y')
                    ->exists();

                if ($exists) {
                    return redirect()->back()
                        ->with('error', 'Payment already exists for this month');
                }
            }

            // Get current metal price
            $currentMetalPrice = $scheme->metal->price_per_gram;

            // Calculate gold weight or wallet amount based on scheme type
            $goldWeightAdded = null;
            $walletAmountAdded = null;

            if ($schemeType->isWeightBased()) {
                // WEIGHT_BASED: Convert amount to gold weight
                $goldWeightAdded = $paidAmount / $currentMetalPrice;
            } else {
                // VALUE_BASED and DIGI_GOLD: Store as amount
                $walletAmountAdded = $paidAmount;
            }

            // Create payment record
            $payment = SchemePayment::create([
                'user_id' => $enrollment->user_id,
                'scheme_enrollment_id' => $enrollment->id,
                'payment_month' => $currentMonth,
                'paid_amount' => $paidAmount,
                'gold_price_per_gram' => $currentMetalPrice,
                'gold_weight_added' => $goldWeightAdded,
                'wallet_amount_added' => $walletAmountAdded,
                'payment_status' => 'Y',
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id ?? 'ADMIN_' . time(),
                'paid_at' => now(),
            ]);

            // Update or create wallet
            $wallet = Wallet::firstOrCreate(
                [
                    'user_id' => $enrollment->user_id,
                    'scheme_enrollment_id' => $enrollment->id,
                    'metal_id' => $scheme->metal_id,
                ],
                [
                    'total_gold_weight' => 0,
                    'total_amount' => 0,
                ]
            );

            if ($goldWeightAdded) {
                $wallet->total_gold_weight += $goldWeightAdded;
            }

            if ($walletAmountAdded) {
                $wallet->total_amount += $walletAmountAdded;
            }

            $wallet->save();

            // Create wallet transaction
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'scheme_payment_id' => $payment->id,
                'transaction_type' => 'credit',
                'gold_weight' => $goldWeightAdded,
                'amount' => $walletAmountAdded,
                'description' => "Scheme payment for {$scheme->title} (Admin)",
            ]);

            // Increment months completed
            $enrollment->increment('months_completed');

            DB::commit();

            return redirect()->route('enrollments.show', $enrollment->id)
                ->with('success', 'Payment processed successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Payment processing failed: ' . $e->getMessage())
                ->withInput();
        }
    }
}