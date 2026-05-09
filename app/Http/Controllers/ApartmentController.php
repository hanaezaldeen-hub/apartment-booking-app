<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Review;
//use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApartmentController extends Controller
{
    public function index()
    {

        $apartments = Apartment::with('features')->get();
        $apartments = Apartment::withAvg('reviews', 'rating')->with('features')->get();

        $apartments->each(function ($apartment) {

            if (isset($apartment->reviews_avg_rate)) {
                $apartment->average_rating = round((float) $apartment->reviews_avg_rate, 2);
            } else {
                $apartment->average_rating = 0.0;
            }
            unset($apartment->reviews_avg_rate);
        });

        return response()->json([
            'apartments' => $apartments
        ], 200);
    }

        public function showByID()
    {

        $apartment = Apartment::with('features')->get();

        return response()->json(['apartment' => $apartment]);
    }

    public function search(Request $request)
    {
      $query = Apartment::query()
        ->with('features')
        ->withAvg('reviews', 'rating');

    // 1. التصفية حسب العنوان (Title)
    if ($request->filled('title')) {
        $query->where('title', 'like', '%' . $request->input('title') . '%');
    }

    // 2. التصفية حسب المنطقة (Area/Location)
    if ($request->filled('district')) {
        $query->where('district', $request->input('district'));
    }

    if ($request->filled('city')) {
        $query->where('city', $request->input('city'));
    }

    if ($request->filled('category')) {
        $query->where('category', $request->input('category'));
    }

    if ($request->filled('max_price')) {
        $query->where('price', '<=', (float)$request->input('max_price'));
    }

    $query->orderBy('price', 'desc');

    $apartments = $query->get();

    return response()->json([
        'data' => $apartments,
        'message' => 'Apartments retrieved successfully, filtered by max price and sorted by highest price.'
    ]);
    }



    public function show($id)
    {

        $show = Apartment::find($id);
        return response($show, 200);
    }


       public function addApartment(Request $request)
    {

        $request->validate([
            'owner_id' => 'required|integer|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'number_of_paths' => 'required|integer|min:0',
            'number_of_beds' => 'required|integer|min:1',
            'sqft' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
            'image_url' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'averageRating' => 'required|numeric|min:0|max:5',
            'district' => 'required|numeric|min:0',
        ]);


        $add = Apartment::create([
            'owner_id' => $request->owner_id,
            'title' => $request->title,
            'description' => $request->description,
            'number_of_paths' => $request->number_of_paths,
            'number_of_beds' => $request->number_of_beds,
            'sqft' => $request->sqft,
            'price' => $request->price,
            'is_available' => $request->is_available,
            'image_url' => $request->image_url,
            'city' => $request->city,
            'category' => $request->category,
            'averageRating' => $request->averageRating,
            'district' => $request->district,
        ]);

        return response($add, 201);
    }


    public function review(Request $request, $id)
    {

        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['message' => 'Unauthorized. Please log in.'], 401);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        if (!Apartment::find($id)) {
            return response()->json(['message' => 'Apartment not found.'], 404);
        }
        $review = Review::create([
            'user_id' => $userId,
            'apartment_id' => $id,
            'rating' => $request['rating'],
            'comment' => $request['comment']
        ]);

        return response($review, 200);
    }

    public function filter(Request $request){

        $apartments = Apartment::query()
                                ->where('is_available', true);


        if ($request->title) {

    $apartments->where('title', $request->title);
}
        if ($request->min_paths) {
            $apartments->where('number_of_paths', '>=', $request->min_paths);
        }
        if ($request->min_beds) {
            $apartments->where('number_of_beds', '>=', $request->min_beds);
        }
        if ($request->min_sqft) {
            $apartments->where('sqft', '>=', $request->min_sqft);
        }
        if ($request->max_price) {
            $apartments->where('price', '<=', $request->max_price);
        }

        if ($request->min_price) {
            $apartments->where('price', '>=', $request->min_price);
        }
        $results = $apartments->get();

        if ($results->isEmpty()) {
            return response()->json(['message' => 'No apartments matched your criteria.'], 404);
        }

        return response()->json($results, 200);
    }




    }


