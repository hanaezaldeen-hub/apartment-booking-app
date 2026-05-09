<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{

    public function showProfile(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }


public function updateProfileImages(Request $request)
{
    // 1. التحقق من المستخدم
    $user = auth()->user();
    if (!$user) {
        return response()->json(['message' => 'User not found'], 401);
    }

    // 2. التحقق من صحة الملفات
    $validator = Validator::make($request->all(), [
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        'id_card_image' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    $dataToUpdate = [];
    $folderPath = 'users/' . $user->id;

    // 3. معالجة صورة البروفايل
    if ($request->hasFile('profile_image')) {

        if ($user->profile_image_path && Storage::disk('public')->exists($user->profile_image_path)) {
            Storage::disk('public')->delete($user->profile_image_path);
        }

        $path = $request->file('profile_image')->store($folderPath, 'public');

        $dataToUpdate['profile_image_path'] = $path;
    }

    
    if ($request->hasFile('id_card_image')) {
        if ($user->id_card_image_path && Storage::disk('public')->exists($user->id_card_image_path)) {
            Storage::disk('public')->delete($user->id_card_image_path);
        }

        $path = $request->file('id_card_image')->store($folderPath, 'public');

        // حفظ المسار النسبي
        $dataToUpdate['id_card_image_path'] = $path;
    }

    // 5. تحديث البيانات
    if (!empty($dataToUpdate)) {
        $user->update($dataToUpdate);

        return response()->json([
            'message' => 'Images updated successfully',
            'data' => $user
        ], 200);
    }

    return response()->json(['message' => 'No images uploaded'], 400);
}


    public function updateProfile(Request $request)
    {


        $user = $request->user();

        try {
            $request->validate([
                'first_name' => 'sometimes|required|string|max:255',
                'last_name' => 'sometimes|required|string|max:255',
                // التأكد من أن رقم الهاتف فريد باستثناء الرقم الحالي للمستخدم
                'phone_number' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
                'password' => 'nullable|string|min:6|confirmed',
                'is_abroad' => 'sometimes|boolean',
                'id_image' => 'nullable|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $user->first_name = $request->first_name ?? $user->first_name;
        $user->last_name = $request->last_name ?? $user->last_name;
        $user->phone_number = $request->phone_number ?? $user->phone_number;
        $user->is_abroad = $request->is_abroad ?? $user->is_abroad;
        $user->id_image = $request->id_image ?? $user->id_image;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => $user,
        ]);
    }


    public function approveUser(User $user)
    {
        // التحقق من أن المستخدم ليس المدير الحالي بالفعل
        if ($user->id === auth()->id) {
            return response()->json(['message' => 'Cannot approve your own role.'], 400);
        }

        // هنا نفترض أن "القبول" هو تغيير الدور إلى 'Admin'
        $user->role = 'Admin';
        $user->save();

        return response()->json([
            'message' => "User {$user->first_name} is now an Admin.",
            'user' => $user,
        ]);
    }


    public function destroy(User $user)
    {
        // لا يمكن للمدير حذف نفسه
        if ($user->id === auth()->id) {
            return response()->json(['message' => 'Cannot delete your own account.'], 400);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully.'], 200);
    }
}

