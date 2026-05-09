<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Feature extends Model
{
    // ...
    
    /**
     * العلاقة متعددة إلى متعدد: تربط الميزة بالشقق.
     */
    public function apartments(): BelongsToMany
    {
        return $this->belongsToMany(Apartment::class);
    }
}

