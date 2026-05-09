<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * جلب جميع المراجعات لشقة معينة
     *
     * @param int $apartmentId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReviewsByApartment(int $apartmentId)
    {
        $reviews = Review::where('apartment_id', $apartmentId)
                          ->latest() 
                          ->get();

        $averageRate = Review::where('apartment_id', $apartmentId)->avg('rating');

        // يمكن تنسيق الـ decimal
        $formattedAverageRate = round((float) $averageRate, 2);


        // 3. إرجاع البيانات
        return response()->json([
            'status' => 'success',
            'apartment_id' => $apartmentId,
            'average_rate' => $formattedAverageRate, // متوسط التقييم
            'reviews_count' => $reviews->count(),     // عدد المراجعات
            'reviews' => $reviews,                    // قائمة المراجعات
        ], 200);
    }
}
