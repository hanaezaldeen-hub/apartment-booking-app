<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;
    
    // ✅ يجب تعريف اسم الجدول صراحةً إذا كان يختلف عن التسمية القياسية (reviews بدلاً من ratings)
    protected $table = 'reviews'; 

    protected $guarded = [
     
    ];

    /**
     * العلاقة مع المستخدم (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * العلاقة مع الشقة (Apartment).
     */
    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }
}