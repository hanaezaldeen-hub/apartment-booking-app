<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Controller;

class VerificationController extends Controller
{
    /**
     * يستقبل ويرفع صور التحقق (الصورة الشخصية وصورة البطاقة).
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */


public function uploadVerificationImages(Request $request)
{
    $request->validate([
        'profile_image' => 'required|image|max:2048',
        'id_card_image' => 'required|image|max:2048',
    ]);

    $profileImageFile = $request->file('profile_image');
    $idCardImageFile = $request->file('id_card_image');


    if (is_null($profileImageFile) || is_null($idCardImageFile)) {
         return response()->json(['message' => 'الملفات مفقودة في طلب Multipart. (400)'], 400);
    }


    return response()->json([
        'message' => ' الملفات وصلت بنجاح، المشكلة في التخزين.',
        // عرض اسم الملف للتأكيد
        'file_name' => $profileImageFile->getClientOriginalName()
    ], 200);

}
}
