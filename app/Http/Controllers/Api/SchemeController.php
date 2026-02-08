<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Scheme;
use App\Models\SchemeType;
use App\Models\SchemeEnrollment;
use App\Models\SchemePayment;
use App\Models\Wallet;
use App\Models\MetalPrice;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;
use Carbon\Carbon;

class SchemeController extends Controller
{
    private $razorpay;

    public function __construct()
    {
        $this->razorpay = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );
    }

    
    public function index()
    {
        $schemes = Scheme::with(['schemeType', 'metal','image'])
            ->active()
            ->get()
            ->map(function($scheme) {
                return [
                    'scheme_id' => $scheme->id,
                    'title' => $scheme->title,
                    'description' => $scheme->description,
                    'scheme_type_id' => $scheme->scheme_type_id,
                    'scheme_type_code' => $scheme->schemeType->code ?? null,
                    'scheme_type_name' => $scheme->schemeType->name ?? null,
                    'metal_id' => $scheme->metal_id,
                    'metal_name' => $scheme->metal->metal_name ?? null,
                    'current_metal_price' => (float) $scheme->metal->price_per_gram ?? 0,
                    'min_amount' => (float) $scheme->min_amount,
                    'max_amount' => (float) $scheme->max_amount,
                    'duration_months' => $scheme->duration_months,
                    'bonus_percentage' => (float) $scheme->bonus_percentage,
                    'image_url' => $scheme->image
                    ? asset($scheme->image->scheme_image_path)
                    : null,
                ];
            });

        return response()->json([
            'success' => true,
            'total' => $schemes->count(),
            'scheme_data' => $schemes
        ]);
    }

    
    public function enrolledSchemes(Request $request)
    {
        $userId = Auth::id() ?? $request->user_id;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User authentication required'
            ], 401);
        }

        $currentMonth = date('Y-m');

        $enrollments = SchemeEnrollment::with(['scheme.schemeType', 'scheme.metal','scheme.image'])
            ->where('user_id', $userId)
            ->get()
            ->map(function($enrollment) use ($currentMonth) {
                $scheme = $enrollment->scheme;
                
                $payments = SchemePayment::where('scheme_enrollment_id', $enrollment->id)
                    ->orderBy('payment_month', 'asc')
                    ->get();

                $totalPaid = $payments->where('payment_status', 'Y')->sum('paid_amount');
                $totalgram = $payments->where('payment_status', 'Y')->sum('gold_weight_added');
                $totalwallet = $payments->where('payment_status', 'Y')->sum('wallet_amount_added');

                $paymentHistory = [];
                foreach ($payments as $payment) {
                    if ($payment->payment_status === 'Y') {
                        $paymentHistory[] = [
                            'month' => Carbon::parse($payment->paid_at)->format('Y-m-d'),
                            'paid_amount' => (float) $payment->paid_amount,
                            'payment_status' => $payment->payment_status,
                            'gold_weight_added' => $payment->gold_weight_added ? number_format($payment->gold_weight_added, 4) : '',
                            'wallet_amount_added' => $payment->wallet_amount_added ? (float) $payment->wallet_amount_added : '',
                        ];
                    }
                }

                return [
                    'enrollment_id' => $enrollment->id,
                    'scheme_id' => $scheme->id,
                    'title' => $scheme->title,
                    'description' => $scheme->description,
                    'image_url' => $scheme->image
                        ? asset($scheme->image->scheme_image_path)
                        : null,
                    'scheme_type_id' => $scheme->scheme_type_id,
                    'scheme_type_code' => $scheme->schemeType->code ?? '',
                    'scheme_type_name' => $scheme->schemeType->name ?? '',
                    'metal_id' => $scheme->metal_id,
                    'metal_name' => $scheme->metal->metal_name ?? '',
                    'min_amount' => (float) $scheme->min_amount,
                    'max_amount' => (float) $scheme->max_amount,
                    'enrollment_date' => $enrollment->enrollment_date?->format('Y-m-d'),
                    'maturity_date' => $enrollment->maturity_date?->format('Y-m-d') ?? '',
                    'months_completed' => $enrollment->months_completed,
                    'is_active' => (int) $enrollment->is_active,
                    'status' =>  $enrollment->status,
                    'total_months' => $scheme->duration_months ?? '',
                    'total_payed' => $totalPaid > 0 ? (float) $totalPaid : '',
                    'totalgram' => $totalgram > 0 ? (float) $totalgram : '',
                    'totalwallet' => $totalwallet > 0 ? (float) $totalwallet : '',
                    'payment' => count($paymentHistory) > 0 ? $paymentHistory : '',
                ];
            });

        return response()->json([
            'success' => true,
            'total' => $enrollments->count(),
            'scheme_data' => $enrollments
        ]);
    }

   
    public function enroll(Request $request)
    {
        $userId = Auth::id() ?? $request->user_id;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User authentication required'
            ], 401);
        }

        // Get scheme first to check type
        $scheme = Scheme::with('schemeType')->findOrFail($request->scheme_id);

        // Dynamic validation based on scheme type
        $validationRules = [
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

        // Only require monthly_amount for WEIGHT_BASED and VALUE_BASED schemes
        if ($scheme->schemeType->code !== 'DIGI_GOLD') {
            $validationRules['monthly_amount'] = 'required|numeric|min:1';
        }

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Validate monthly amount range only for non-DIGI_GOLD schemes
        if ($scheme->schemeType->code !== 'DIGI_GOLD') {
            if ($request->monthly_amount < $scheme->min_amount || $request->monthly_amount > $scheme->max_amount) {
                return response()->json([
                    'success' => false,
                    'message' => "Monthly amount must be between {$scheme->min_amount} and {$scheme->max_amount}"
                ], 400);
            }
        }

        // Check if already enrolled
        $exists = SchemeEnrollment::where('user_id', $userId)
            ->where('scheme_id', $request->scheme_id)
            ->where('status', 'active')
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Already enrolled in this scheme'
            ], 400);
        }

        // Create enrollment data
        $enrollmentData = [
            'user_id' => $userId,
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

        // Handle Gas Bill Photo Upload
        if ($request->hasFile('gas_bill_photo')) {
            $file = $request->file('gas_bill_photo');
            $fileName = time() . '_gas_bill_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/scheme_enrollments'), $fileName);
            $enrollmentData['gas_bill_photo'] = 'uploads/scheme_enrollments/' . $fileName;
        }

        // Handle Live Photo Upload
        if ($request->hasFile('live_photo')) {
            $file = $request->file('live_photo');
            $fileName = time() . '_live_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/scheme_enrollments'), $fileName);
            $enrollmentData['live_photo'] = 'uploads/scheme_enrollments/' . $fileName;
        }

        // Create enrollment
        $enrollment = SchemeEnrollment::create($enrollmentData);

        // Prepare response data
        $responseData = [
            'enrollment_id' => $enrollment->id,
            'scheme_id' => $scheme->id,
            'scheme_type' => $scheme->schemeType->code,
            'duration_months' => $scheme->schemeType->code === 'DIGI_GOLD'
                ? null
                : $scheme->duration_months,
            'maturity_date' => $scheme->schemeType->code === 'DIGI_GOLD'
                ? null
                : $enrollment->maturity_date?->format('Y-m-d'),
            'name' => $enrollment->name,
            'phone' => $enrollment->phone,
            'gas_bill_photo' => $enrollment->gas_bill_photo ? url($enrollment->gas_bill_photo) : null,
            'live_photo' => $enrollment->live_photo ? url($enrollment->live_photo) : null,
        ];

        // Add monthly_amount to response only for non-DIGI_GOLD schemes
        if ($scheme->schemeType->code !== 'DIGI_GOLD') {
            $responseData['monthly_amount'] = (float) $enrollment->monthly_amount;
        }

        return response()->json([
            'success' => true,
            'message' => 'Successfully enrolled in scheme',
            'data' => $responseData
        ]);
    }

    
    public function createPaymentOrder(Request $request)
    {
        $userId = Auth::id() ?? $request->user_id;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User authentication required'
            ], 401);
        }

        // Get enrollment to check scheme type
        $enrollment = SchemeEnrollment::with('scheme.schemeType')
            ->where('id', $request->enrollment_id)
            ->where('user_id', $userId)
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment not found'
            ], 404);
        }

        // Check if enrollment is active
        if ($enrollment->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'This scheme enrollment is ' . $enrollment->status . '. No further payments allowed.'
            ], 400);
        }

        // Check if scheme duration is completed
        if ($enrollment->scheme->duration_months && 
            $enrollment->months_completed >= $enrollment->scheme->duration_months) {
            return response()->json([
                'success' => false,
                'message' => 'Scheme duration completed. All ' . $enrollment->scheme->duration_months . ' months have been paid.'
            ], 400);
        }

        // Dynamic validation based on scheme type
        $validationRules = [
            'enrollment_id' => 'required|exists:scheme_enrollments,id',
        ];

        // For DIGI_GOLD, scheme_amount is required
        if ($enrollment->scheme->schemeType->code === 'DIGI_GOLD') {
            $validationRules['scheme_amount'] = 'required|numeric|min:1';
        }

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $currentMonth = date('Y-m');
            
            // Determine the payment amount based on scheme type
            $paymentAmount = 0;
            if ($enrollment->scheme->schemeType->code === 'DIGI_GOLD') {
                // For DIGI_GOLD, use the amount from API request
                $paymentAmount = $request->scheme_amount;
                
                // Validate against min/max limits for DIGI_GOLD
                $scheme = $enrollment->scheme;
                if ($paymentAmount < $scheme->min_amount || $paymentAmount > $scheme->max_amount) {
                    return response()->json([
                        'success' => false,
                        'message' => "Payment amount must be between {$scheme->min_amount} and {$scheme->max_amount}"
                    ], 400);
                }
            } else {
                // For WEIGHT_BASED and VALUE_BASED, use monthly_amount from enrollment
                $paymentAmount = $enrollment->monthly_amount;
            }
         
            // Check if payment already exists for current month (only for non-multiple schemes)
            if (!$enrollment->scheme->schemeType->allowsMultipleMonthly()) {
                $exists = SchemePayment::where('scheme_enrollment_id', $enrollment->id)
                    ->where('payment_month', $currentMonth)
                    ->where('payment_status', 'Y')
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Payment already done for this month'
                    ], 400);
                }
            }

            // Create Razorpay order
            $amount = $paymentAmount * 100; // Convert to paise
            $order = $this->razorpay->order->create([
                'amount' => $amount,
                'currency' => 'INR',
                'receipt' => "scheme_{$enrollment->id}_" . time(),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'razorpay_order_id' => $order->id,
                    'amount' => $paymentAmount,
                    'currency' => 'INR',
                    'enrollment_id' => $enrollment->id,
                    'scheme_type' => $enrollment->scheme->schemeType->code,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    
    public function verifyPayment(Request $request)
    {
        $userId = Auth::id() ?? $request->user_id;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User authentication required'
            ], 401);
        }

        // Base validation
        $validationRules = [
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'enrollment_id' => 'required|exists:scheme_enrollments,id',
        ];

        // Get enrollment to check scheme type
        $enrollment = SchemeEnrollment::with(['scheme.schemeType', 'scheme.metal'])
            ->where('id', $request->enrollment_id)
            ->where('user_id', $userId)
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment not found'
            ], 404);
        }

        // Check if scheme duration is completed (safety check)
        if ($enrollment->scheme->duration_months && 
            $enrollment->months_completed >= $enrollment->scheme->duration_months) {
            return response()->json([
                'success' => false,
                'message' => 'Scheme duration already completed. Cannot process payment.'
            ], 400);
        }

        // Add scheme_amount validation only for DIGI_GOLD
        if ($enrollment->scheme->schemeType->code === 'DIGI_GOLD') {
            $validationRules['scheme_amount'] = 'required|numeric|min:1';
        }

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Verify payment signature
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];

            $this->razorpay->utility->verifyPaymentSignature($attributes);

            $scheme = $enrollment->scheme;
            $schemeType = $scheme->schemeType;
            $currentMonth = date('Y-m');

            // Determine the payment amount based on scheme type
            $paidAmount = 0;
            if ($schemeType->code === 'DIGI_GOLD') {
                // For DIGI_GOLD, use the amount from API request
                $paidAmount = $request->scheme_amount;
            } else {
                // For WEIGHT_BASED and VALUE_BASED, use monthly_amount from enrollment
                $paidAmount = $enrollment->monthly_amount;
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
                'user_id' => $userId,
                'scheme_enrollment_id' => $enrollment->id,
                'payment_month' => $currentMonth,
                'paid_amount' => $paidAmount,
                'gold_price_per_gram' => $currentMetalPrice,
                'gold_weight_added' => $goldWeightAdded,
                'wallet_amount_added' => $walletAmountAdded,
                'payment_status' => 'Y',
                'payment_method' => 'Razorpay',
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'transaction_id' => $request->razorpay_payment_id,
                'paid_at' => now(),
            ]);

            // Update or create wallet
            $wallet = Wallet::firstOrCreate(
                [
                    'user_id' => $userId,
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
                'description' => "Scheme payment for {$scheme->title}",
            ]);

            // Increment months completed
            $enrollment->increment('months_completed');

            // Auto-complete scheme if duration reached
            if ($scheme->duration_months && $enrollment->months_completed >= $scheme->duration_months) {
                $enrollment->update([
                    'status' => 'completed',
                    'is_active' => false,
                ]);
            }

            DB::commit();

            $completionMessage = '';
            if ($enrollment->status === 'completed') {
                $completionMessage = ' Your scheme has been completed!';
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment successful' . $completionMessage,
                'data' => [
                    'payment_id' => $payment->id,
                    'paid_amount' => (float) $payment->paid_amount,
                    'gold_weight_added' => $goldWeightAdded ? round($goldWeightAdded, 4) : null,
                    'amount_added' => $walletAmountAdded ? round($walletAmountAdded, 2) : null,
                    'months_completed' => $enrollment->months_completed,
                    'scheme_status' => $enrollment->status,
                    'wallet_balance' => [
                        'total_gold_weight' => round($wallet->total_gold_weight, 4),
                        'total_amount' => round($wallet->total_amount, 2),
                    ]
                ]
            ]);

        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed - invalid signature'
            ], 400);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    
    public function getWallet(Request $request)
    {
        $userId = Auth::id() ?? $request->user_id;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User authentication required'
            ], 401);
        }

        $wallets = Wallet::with(['metal', 'enrollment.scheme'])
            ->where('user_id', $userId)
            ->get()
            ->map(function ($wallet) {
                return [
                    'scheme_enrollment_id' => $wallet->scheme_enrollment_id,
                    'scheme_name' => $wallet->enrollment->scheme->title ?? null,
                    'metal_name' => $wallet->metal->metal_name,
                    'current_price' => (float) $wallet->metal->price_per_gram,
                    'total_gold_weight' => round($wallet->total_gold_weight, 4),
                    'total_amount' => round($wallet->total_amount, 2),
                    'current_value' => round(
                        $wallet->total_gold_weight * $wallet->metal->price_per_gram,
                        2
                    ),
                ];
            });

        return response()->json([
            'success' => true,
            'wallets' => $wallets
        ]);
    }

    
    public function paymentHistory($enrollmentId)
    {
        $userId = Auth::id();

        $enrollment = SchemeEnrollment::where('id', $enrollmentId)
            ->where('user_id', $userId)
            ->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment not found'
            ], 404);
        }

        $payments = SchemePayment::where('scheme_enrollment_id', $enrollmentId)
            ->orderBy('payment_month', 'desc')
            ->get()
            ->map(function($payment) {
                return [
                    'payment_id' => $payment->id,
                    'payment_month' => $payment->payment_month,
                    'paid_amount' => (float) $payment->paid_amount,
                    'gold_price_per_gram' => (float) $payment->gold_price_per_gram,
                    'gold_weight_added' => $payment->gold_weight_added ? (float) $payment->gold_weight_added : null,
                    'wallet_amount_added' => $payment->wallet_amount_added ? (float) $payment->wallet_amount_added : null,
                    'payment_status' => $payment->payment_status,
                    'payment_method' => $payment->payment_method,
                    'paid_at' => $payment->paid_at?->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'success' => true,
            'payments' => $payments
        ]);
    }

   
    public function getSchemeTypes()
    {
        $types = SchemeType::active()->get()->map(function($type) {
            return [
                'id' => $type->id,
                'code' => $type->code,
                'name' => $type->name,
                'description' => $type->description,
                'allow_multiple_monthly' => $type->allow_multiple_monthly,
            ];
        });

        return response()->json([
            'success' => true,
            'scheme_types' => $types
        ]);
    }

   
    public function getMetalPrices()
    {
        $metals = MetalPrice::all()->map(function($metal) {
            return [
                'id' => $metal->id,
                'metal_name' => $metal->metal_name,
                'price_per_gram' => (float) $metal->price_per_gram,
                'unit' => $metal->unit,
                'updated_at' => $metal->updated_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'metals' => $metals
        ]);
    }
}