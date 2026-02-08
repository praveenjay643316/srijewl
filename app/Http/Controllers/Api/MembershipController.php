<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Membership;
use Illuminate\Support\Facades\Validator;

class MembershipController extends Controller
{
    // 🟢 Store Membership
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                => 'required|string|max:100',
            'relationship_name'   => 'nullable|string|max:100',
            'address'             => 'nullable|string',
            'date_of_birth'       => 'nullable|date',
            'date_of_anniversary' => 'nullable|date',
            'phone'               => 'required|string|max:20',
            'aadhar_number'       => 'nullable|string|max:20',
            'pan_number'          => 'nullable|string|max:20',
            'referral_number'     => 'nullable|string|max:50',
            'gas_bill_photo'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
            'live_photo'          => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // 🟢 Handle Gas Bill Photo Upload
        if ($request->hasFile('gas_bill_photo')) {
            $file = $request->file('gas_bill_photo');
            $fileName = time() . '_gas_bill_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/memberships'), $fileName);
            $data['gas_bill_photo'] = 'uploads/memberships/' . $fileName;
        }

        // 🟢 Handle Live Photo Upload
        if ($request->hasFile('live_photo')) {
            $file = $request->file('live_photo');
            $fileName = time() . '_live_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/memberships'), $fileName);
            $data['live_photo'] = 'uploads/memberships/' . $fileName;
        }

        // 🟢 Create Membership Record
        $membership = Membership::create($data);

        // Add full URL for response
        if ($membership->gas_bill_photo) {
            $membership->gas_bill_photo = url($membership->gas_bill_photo);
        }
        if ($membership->live_photo) {
            $membership->live_photo = url($membership->live_photo);
        }

        return response()->json([
            'code' => 201,
            'message' => 'Membership created successfully',
            'data' => $membership,
        ]);
    }
}
