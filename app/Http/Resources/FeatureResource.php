<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeatureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
   // ملف app/Http/Resources/FeatureResource.php

public function toArray($request)
{
    // نكتفي بعرض الـ ID والاسم فقط للميزة
    return [
        'id' => $this->id,
        'name' => $this->name,
    ];
}
}
