<?php

namespace App\Models;
//App\Models\User.php
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens ,HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone_number',
        'password',
        'role',
        'is_abroad',
        'id_image',
        'status',
        'balance' ,
        'profile_image_path',
        'id_card_image_path'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];
    // المستخدم (المالك) يمتلك شقق متعددة
    public function apartments(): HasMany
    {
        return $this->hasMany(Apartment::class, 'owner_id');
    }

    // المستخدم (المستأجر) لديه حجوزات متعددة
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'tenant_id');
    }

    // المستخدم يكتب تقييمات متعددة
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getProfileImageUrlAttribute()
{
    // يتأكد ما إذا كان المسار موجوداً قبل إنشاء الرابط
    if ($this->profile_image_path) {
        // يستخدم Storage Facade للحصول على الرابط العام (URL)
        return Storage::url($this->profile_image_path);
    }
    return asset('images/default-profile.png'); // صورة افتراضية
}

/**
 * خصم مبلغ من رصيد المستخدم
 */
public function deductBalance($amount, $description = 'دفع حجز شقة')
{
    if ($this->balance < $amount) {
        throw new \Exception('الرصيد غير كافٍ لإكمال العملية');
    }

    $this->balance -= $amount;
    $this->save();

    // اختياري: تسجيل المعاملة إذا كان عندك جدول wallet_transactions
    // WalletTransaction::create([...]);
}

/**
 * إعادة مبلغ إلى رصيد المستخدم (استرداد)
 */
public function refundBalance($amount, $description = 'استرداد مبلغ حجز ملغى')
{
    $this->balance += $amount;
    $this->save();

    // اختياري: تسجيل المعاملة
    // WalletTransaction::create([...]);
}
}

