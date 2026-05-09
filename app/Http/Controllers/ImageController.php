<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function upload(Request $request)
    {
        // 1. التحقق من صحة الطلب (البيانات المدخلة)
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // 2MB Max
            'title' => 'nullable|string|max:255',
        ]);

        // 2. التحقق من وجود الملف
        if ($request->hasFile('image')) {

            // حفظ الملف في مجلد storage/app/public/images
            $path = $request->file('image')->store('public/images'); 

            // 3. الحصول على رابط الصورة العام
            $url = Storage::url($path); 

            // 4. تخزين الرابط في قاعدة البيانات
            $image = Image::create([
                'title' => $request->input('title', 'Default Image Title'),
                'url' => $url,
            ]);

            return response()->json([
                'message' => 'Image uploaded successfully',
                'image_url' => $url,
                'image_id' => $image->id
            ], 200);
        }

        return response()->json(['message' => 'No image found in request'], 400);
    }
}