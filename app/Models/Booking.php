<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Booking extends Model
{

    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'full_Name',
        'phone_number',
        'tenant_id',
        'apartment_id',
        'start_date',
        'end_date',
        'status',
    ];
    
    /**
     * العلاقة مع جدول المستخدمين (المستأجر).
     * @return BelongsTo
     */
    public function tenant(): BelongsTo
    {
        // tenant_id يشير إلى id في جدول users
        return $this->belongsTo(User::class, 'tenant_id');
    }

    /**
     * العلاقة مع جدول الشقق.
     * @return BelongsTo
     */
    public function apartment(): BelongsTo
    {
        return $this->belongsTo(Apartment::class);
    }
    
    /**
     * العلاقة مع جدول الدفعات (Payments).
     * المخطط يظهر 1:1 أو 1:M، سنستخدم HasOne كافتراضية للدفعية الأولى/الرئيسية
     * @return HasOne
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
    
    /**
     * العلاقة مع جدول المستخدمين (Users) عبر الجدول المحوري user_booking.
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        // يحدد الجدول المحوري user_booking
        return $this->belongsToMany(User::class, 'user_booking', 'booking_id', 'user_id');
    }
}

