<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\FeatureResource; // استيراد Resource الميزات


class ApartmentResource extends JsonResource
{



public function toArray($request)
{
    return [
        'id' => $this->id,
        'title' => $this->title,
        'description' => $this->description,
        'district' => $this->district,
        // ... باقي الحقول ...
        'price' => $this->price,
        'reviews_avg_rating' => $this->reviews_avg_rating,
        
        // ✨ تضمين الميزات المرتبطة باستخدام الـ Resource
        'features' => FeatureResource::collection($this->whenLoaded('features')),
    ];
}
}
