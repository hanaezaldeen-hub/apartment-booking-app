<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{


    public function register(Request $request)
    {
        try {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'phone_number' => 'required|string|unique:users|max:20',
                'password' => 'required|string|min:6|confirmed',
                'role' => 'required|in:Renter,Owner,Admin',
                'is_abroad' => 'boolean',
                'id_image' => 'nullable|string',
            ]);

            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone_number' => $request->phone_number,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_abroad' => $request->is_abroad ?? false,
                'id_image' => $request->id_image,
                'balance' => 50000.00,
                'status' => 'pending', 
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'message' => 'تم التسجيل بنجاح! تم إضافة رصيد افتراضي لحسابك.',
                'user' => $user,
                'balance' => $user->balance,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'phone_number' => 'required|string|max:20',
                'password' => 'required|string|min:6',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $user = User::where('phone_number', $request->phone_number)->first();

        // التحقق من وجود المستخدم وتطابق كلمة المرور
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token,
        ]);
    }


    public function logout(Request $request)
    {
        // حذف الرمز المميز الحالي الذي يستخدمه المستخدم
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Successfully logged out.'], 200);
    }
}
