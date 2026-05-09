<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\ApartmentImage;


class Apartment extends Model
{


    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'number_of_paths',
        'number_of_beds',
        'sqft',
        'price',
        'is_available',
        'category',
        'image_url',
        'category',
        'district',
        'city',
        'averageRating'
    ];

    // الشقة تعود لمالك واحد
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    

    // الشقة لديها صور متعددة
    public function images(): HasMany
    {
        return $this->hasMany(ApartmentImage::class); // ستحتاج لإنشاء هذا النموذج
    }

    // الشقة لديها ميزات متعددة (علاقة Many-to-Many)
    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'apartment_amenities');
    }

    // الشقة لديها حجوزات متعددة
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // الشقة لديها تقييمات متعددة
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function features(): BelongsToMany
    {
        // استخدام جدول الربط الافتراضي (apartment_feature)
        return $this->belongsToMany(Feature::class);
    }


    //  use HasFactory;

   public function scopePriceMax($query, $maxPrice)
{
    // يجب أن تكون القيمة $maxPrice هنا رقمًا (رقم عشري أو صحيح)
    return $query->where('price', '<=', $maxPrice);
}
    
    // Scope للبحث حسب الاسم
    public function scopeNameSearch($query, $title)
    {
        return $query->where('title', 'like', '%' . $title . '%');
    }

    // Scope للبحث حسب المنطقة
    public function scopeOfRegion($query, $district)
    {
        return $query->where('district', $district);
    }

    // Scope للبحث حسب المدينة
    public function scopeOfCity($query, $city)
    {
        return $query->where('city', $city);
    }

    protected $guarded  = [];

    protected $casts = [
        'is_available' => 'boolean',
        'price' => 'decimal:2',
    ];

   
}
