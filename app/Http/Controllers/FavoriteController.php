<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth; 

class FavoriteController extends Controller
{
    
    public function index()
    {
       
        $favorites = Favorite::with('apartment') 
            ->where('user_id', Auth::id()) 
            ->get();

        return response()->json([$favorites
        ], 200);
    }

       
 

   
public function AddToFavorite($apartmentId)
    {
      
        $userId = Auth::id(); 


        

        // 1. التأكد من وجود الشقة
        if (!Apartment::where('id', $apartmentId)->exists()) {
             return response()->json(['message' => 'Apartment not found.'], 404);
        }

        // 2. البحث عن السجل الموجود
        $favorite = Favorite::where('user_id', $userId)
                            ->where('apartment_id', $apartmentId)
                            ->first();

        // 3. المنطق الأساسي لعملية التبديل (Toggle)
        if ($favorite) {
            // السجل موجود: حذف (إزالة من المفضلة)
            $favorite->delete();
            $message = 'Apartment removed from favorites.';
            $status = 'removed';
        } else {
            // السجل غير موجود: إضافة إلى المفضلة
            Favorite::create([
                'user_id' => $userId,
                'apartment_id' => $apartmentId,
            ]);
            $message = 'Apartment added to favorites!';
            $status = 'added';
        }

        return response()->json([
            'message' => $message,
            'status' => $status,
            'apartment_id' => $apartmentId,
        ], 200);
    }

    public function favState($apartmentId)
    {
      
        $userId = Auth::id(); 


        

        // 1. التأكد من وجود الشقة
        if (!Apartment::where('id', $apartmentId)->exists()) {
             return response()->json(['message' => 'Apartment not found.'], 404);
        }

        // 2. البحث عن السجل الموجود
        $favorite = Favorite::where('user_id', $userId)
                            ->where('apartment_id', $apartmentId)
                            ->first();

        

        return response()->json([
            'state' => $favorite
        ], 200);
    }
}