<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use App\Models\User;
use App\Models\UserOtp;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    // Signup
 public function signup(Request $request)
{
    $validatedData = $request->validate([
        'phone' => 'required|string|unique:users,phone|min:10|max:15',
        'email' => 'nullable|email|unique:users,email|max:255',
        'name' => 'nullable|string|max:255',
        'role_id' => 'nullable|exists:roles,id',
    ]);

    try {
        $user = User::create([
            'phone' => $validatedData['phone'],
            'email' => $validatedData['email'] ?? null,
            'name' => $validatedData['name'] ?? 'Customer',
            'is_verified' => false,
        ]);

        if (!empty($validatedData['role_id'])) {
            $user->roles()->sync([$validatedData['role_id']]);
        } else {
            $user->roles()->sync([3]);
        }

        // ======================
        // 2FACTOR OTP SEND
        // ======================
        $apiKey = "7d644261-df0f-11f0-a6b2-0200cd936042"; // <-- Hardcoded
        $phone  = $validatedData['phone'];

        $response = Http::get("https://2factor.in/API/V1/$apiKey/SMS/$phone/AUTOGEN/OTP1");

        if ($response->failed() || $response['Status'] != 'Success') {
            return response()->json([
                'status' => false,
                'message' => 'Failed to send OTP',
                'api_response' => $response->json()
            ], 500);
        }

        // Save Session ID to verify later
        UserOtp::create([
            'user_id' => $user->id,
            'otp' => 123456, // not storing OTP because 2Factor handles OTP
            'session_id' => $response['Details'],
            'expires_at' => now()->addMinutes(10),
        ]);

        return response()->json([
            'status' => true,
            'code' => 201,
            'message' => 'Signup successful. OTP sent to phone.',
            'data' => [
                'user_id' => $user->id,
                'session_id' => $response['Details'],
            ],
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'code' => 500,
            'message' => 'Signup failed',
            'error' => $e->getMessage(),
        ], 500);
    }
}


public function verifyOtp(Request $request)
{
    $validatedData = $request->validate([
        'user_id' => 'required|exists:users,id',
        'otp'     => 'required|digits:6',
    ]);

    // Get OTP session data
    $otpData = UserOtp::where('user_id', $validatedData['user_id'])
        ->where('expires_at', '>=', now())
        ->first();

    if (!$otpData || !$otpData->session_id) {
        return response()->json([
            'status' => false,
            'code' => 400,
            'message' => 'OTP session expired or not found',
        ], 400);
    }

    // ======================
    // VERIFY WITH 2FACTOR
    // ======================
    $apiKey = "7d644261-df0f-11f0-a6b2-0200cd936042";
    $sessionId = $otpData->session_id;
    $otp = $validatedData['otp'];

    $url = "https://2factor.in/API/V1/$apiKey/SMS/VERIFY/$sessionId/$otp";

    $response = Http::get($url)->json();

    if (!isset($response['Status']) || $response['Status'] !== 'Success') {
        return response()->json([
            'status' => false,
            'code' => 400,
            'message' => 'Invalid or expired OTP',
            'api_response' => $response
        ], 400);
    }

    // ======================
    // OTP VERIFIED SUCCESS
    // ======================
    $user = User::find($validatedData['user_id']);
    $user->is_verified = true;
    $user->save();

    // Delete OTP record
    $otpData->delete();

    // Create Login Token
    $token = $user->createToken('authToken')->plainTextToken;

    return response()->json([
        'status' => true,
        'code' => 200,
        'message' => 'OTP verified successfully',
        'data' => [
            'user'  => $user,
            'token' => $token,
        ],
    ], 200);
}

    // Login


public function login(Request $request)
{
    $validatedData = $request->validate([
        'phone' => 'required|string|min:10|max:15',
    ]);

    // Find user
    $user = User::where('phone', $validatedData['phone'])->first();

    if (!$user) {
        return response()->json([
            'status' => false,
            'code' => 404,
            'message' => 'User not found. Please signup first.',
        ], 404);
    }

    // Delete old OTPs
    UserOtp::where('user_id', $user->id)->delete();

    // ======================
    // 2FACTOR OTP SEND
    // ======================
    $apiKey = "7d644261-df0f-11f0-a6b2-0200cd936042";   // hardcoded as requested
    $phone  = $validatedData['phone'];

    $url = "https://2factor.in/API/V1/$apiKey/SMS/$phone/AUTOGEN/OTP1";

    $response = Http::get($url);

    if ($response->failed() || $response['Status'] != 'Success') {
        return response()->json([
            'status' => false,
            'message' => 'Failed to send OTP',
            'api_response' => $response->json()
        ], 500);
    }

    // Save session ID
    UserOtp::create([
        'user_id'    => $user->id,
        'otp'        => 123456,                 // Not storing OTP because 2Factor generates it
        'session_id' => $response['Details'], // This is needed for verification
        'expires_at' => now()->addMinutes(10),
    ]);

    return response()->json([
        'status' => true,
        'code' => 200,
        'message' => 'OTP sent successfully. Please verify to login.',
        'data' => [
            'user_id'    => $user->id,
            'session_id' => $response['Details'],
        ],
    ]);
}




    // Logout
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Logout successful',
        ]);
    }

    // Profile
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    // Update Profile
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|min:8|confirmed',
        ]);

        if ($request->has('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->update($request->only(['name', 'email']));

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Profile updated successfully',
            'user' => $user,
        ]);
    }

    // Forgot Password
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? response()->json([
                'status' => true,
                'code' => 200,
                'message' => __($status),
            ])
            : response()->json([
                'status' => false,
                'code' => 400,
                'message' => __($status),
            ], 400);
    }

    // Reset Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json([
                'status' => true,
                'code' => 200,
                'message' => __($status),
            ])
            : response()->json([
                'status' => false,
                'code' => 400,
                'message' => __($status),
            ], 400);
    }
    public function driverLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to authenticate the user
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Retrieve the authenticated user
        $user = Auth::user();

        // Check if the user's role_id is 3 (Customer)
        if ($user->role_id !== 1) {
            Auth::logout(); // Log the user out to clear any session or token
            return response()->json(['message' => 'Access restricted to customers only'], 403);
        }

        // Generate the token for the user
        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'code' => 200,
            'user' => $user,
            'token' => $token,
        ]);
    }
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }

        // Delete user-related data (customize this part)
        // Example: Delete related orders, preferences, etc.

        // Delete user account
        $user->delete();

        return response()->json(['message' => 'Account and associated data deleted successfully']);
    }
}
