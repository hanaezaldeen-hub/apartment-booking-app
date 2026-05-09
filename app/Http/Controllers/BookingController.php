<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * عرض قائمة بجميع الحجوزات للمستخدم المصادق عليه.
     */
    public function index()
    {
        $user = Auth::user();
        $bookings = $user->bookings()->with(['apartment', 'tenant'])->where('status', 'pending')->get();
        return response()->json($bookings);
    }

    /**
     * إنشاء حجز جديد.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'apartment_id' => 'required|exists:apartments,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'phone_number' => 'required|string|max:15',
            'full_Name' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $apartment = Apartment::findOrFail($request->apartment_id);

        // حساب عدد الأيام والمبلغ الكلي
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $days = $endDate->diffInDays($startDate) + 1; // +1 ليشمل يوم الوصول والمغادرة
        $totalAmount = $days * $apartment->daily_price;

        // التحقق من تداخل التواريخ مع حجوزات مقبولة
        $isOverlap = Booking::where('apartment_id', $request->apartment_id)
            ->where('status', 'accepted')
            ->where(function ($query) use ($request) {
                $query->where('start_date', '<', $request->end_date)
                      ->where('end_date', '>', $request->start_date);
            })
            ->exists();

        if ($isOverlap) {
            return response()->json(['message' => 'هذه الشقة محجوزة بالفعل في الفترة المحددة.'], 409);
        }

        // التحقق من رصيد المستخدم (يجب أن يكون كافياً للحجز)
        $user = Auth::user();
        if ($user->balance < $totalAmount) {
            return response()->json([
                'message' => 'رصيدك غير كافٍ لإكمال الحجز.',
                'required_amount' => $totalAmount,
                'current_balance' => $user->balance
            ], 400);
        }

        $booking = DB::transaction(function () use (
            $request, $apartment, $totalAmount, $days, $user
        ) {
            $booking = Booking::create([
                'tenant_id' => Auth::id(),
                'apartment_id' => $request->apartment_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'phone_number' => $request->phone_number,
                'full_Name' => $request->full_Name,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'days_count' => $days,
            ]);

            return $booking;
        });

        return response()->json([
            'message' => 'تم إنشاء الحجز بنجاح بانتظار موافقة المالك.',
            'booking' => $booking->load('apartment'),
            'total_amount' => $totalAmount
        ], 201);
    }



public function update(Request $request, Booking $booking)
{
    // 1. التحقق من الصلاحيات (أن المستخدم الحالي هو المالك الفعلي للشقة)
    if ($booking->apartment->owner_id !== Auth::id()) {
        return response()->json(['message' => 'غير مصرح لك بتحديث حالة هذا الحجز.'], 403);
    }

    // 2. التحقق من صحة الإدخال (نص بسيط مطلوب)
    $request->validate([
        'status' => 'required|in:accepted,rejected',
    ]);

    // 3. التحقق من حالة الحجز (يجب أن يكون معلقاً للتعديل)
    if ($booking->status !== 'pending') {
        return response()->json(['message' => 'هذا الحجز تم اتخاذ قرار فيه مسبقاً.'], 400);
    }

    // 4. معالجة حالة القبول (العملية المالية)
    if ($request->status === 'accepted') {

        // جلب العلاقات اللازمة للتأكد من وجود البيانات
        $tenant = $booking->tenant;
        $owner = $booking->apartment->owner;
        $amount = $booking->price?? $booking->apartment->price; // استخدام العمود الصحيح

        // التأكد من أن المبلغ رقمي وصحيح لتجنب خطأ Non-numeric
        if (!is_numeric($amount) || $amount <= 0) {
            return response()->json(['message' => 'قيمة السعر في هذا الحجز غير صحيحة.'], 422);
        }

        try {
            return DB::transaction(function () use ($tenant, $owner, $amount, $booking) {

                if ($tenant->balance < $amount) {
                    throw new \Exception('رصيد المستأجر غير كافٍ لإتمام عملية الحجز.');
                }
                $tenant->decrement('balance', $amount);
                $owner->increment('balance', $amount);

                $booking->update(['status' => 'accepted']);
                $tenant->refresh();

                return response()->json([
                    'message' => 'تم قبول الحجز وخصم المبلغ من المستأجر وإضافته للمالك بنجاح.',
                    'details' => [
                        'price' => $amount,
                        'tenant_balance' => $tenant->balance
                    ]
                ], 200);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // 5. في حال الرفض (Rejected)
    $booking->update(['status' => 'rejected']);
    return response()->json(['message' => 'تم رفض الحجز بنجاح.']);
}


    public function cancel(Booking $booking)
{
    // 1. التحقق من أن المستخدم هو صاحب الحجز
    if ($booking->tenant_id !== Auth::id()) {
        return response()->json(['message' => 'غير مصرح لك بإلغاء هذا الحجز.'], 403);
    }

    if (in_array($booking->status, ['canceled', 'rejected'])) {
        return response()->json(['message' => 'هذا الحجز ملغي أو مرفوض بالفعل.'], 400);
    }

    try {
        DB::transaction(function () use ($booking) {
            $oldStatus = $booking->status;
            $amount = $booking->total_amount?? $booking->apartment->price;

            $booking->update(['status' => 'canceled']);

            if ($oldStatus === 'accepted') {
                $tenant = $booking->tenant()->lockForUpdate()->first();
                $owner = $booking->apartment->owner()->lockForUpdate()->first();

                $tenant->refresh();
                $owner->refresh();
                if ($owner->balance < $amount) {
                    throw new \Exception('عذراً، لا يمكن الإلغاء التلقائي حالياً، يرجى التواصل مع الدعم الفني.');
                }

                // خصم من المالك وإعادة للمستأجر
                $owner->decrement('balance', $amount);
                $tenant->increment('balance', $amount);
            }

        });

        return response()->json(['message' => 'تم إلغاء الحجز واسترداد المبلغ إلى حسابك بنجاح.']);

    } catch (\Exception $e) {
        return response()->json(['message' => $e->getMessage()], 400);
    }
}

    public function show(Booking $booking)
    {
        if ($booking->tenant_id !== Auth::id() && $booking->apartment->owner_id !== Auth::id()) {
            return response()->json(['message' => 'غير مصرح لك بعرض هذا الحجز.'], 403);
        }

        return response()->json($booking->load(['apartment', 'tenant', 'users']));
    }

    public function ownerBookings()
    {
        $user = Auth::user();

        $bookings = Booking::whereHas('apartment', function ($q) use ($user) {
            $q->where('owner_id', $user->id);
        })->with(['apartment', 'tenant'])->get();

        return response()->json($bookings->isEmpty()
            ? ['message' => 'لا يوجد حجوزات لعرضها.']
            : $bookings
        );
    }

    public function tenantUpdate(Request $request, Booking $booking)
    {
        if ($booking->tenant_id !== Auth::id()) {
            return response()->json(['message' => 'غير مصرح لك بتعديل هذا الحجز.'], 403);
        }

        if ($booking->status !== 'pending') {
            return response()->json(['message' => 'لا يمكن تعديل الحجز بعد بدء مراجعته أو اتخاذ قرار.'], 400);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date|after_or_equal:today',
            'end_date' => 'nullable|date|after:start_date',
            'phone_number' => 'nullable|string|max:15',
            'full_Name' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // إعادة حساب المبلغ إذا تم تغيير التواريخ
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->start_date);
            $end = Carbon::parse($request->end_date);
            $days = $end->diffInDays($start) + 1;
            $newTotal = $days * $booking->apartment->daily_price;

            // تحقق من الرصيد بعد التعديل
            if (Auth::user()->balance < $newTotal) {
                return response()->json([
                    'message' => 'رصيدك غير كافٍ للتواريخ الجديدة.',
                    'required_amount' => $newTotal
                ], 400);
            }

            // تحقق من التداخل
            $isOverlap = Booking::where('apartment_id', $booking->apartment_id)
                ->where('status', 'accepted')
                ->where('id', '!=', $booking->id)
                ->where(function ($query) use ($request) {
                    $query->where('start_date', '<', $request->end_date)
                          ->where('end_date', '>', $request->start_date);
                })->exists();

            if ($isOverlap) {
                return response()->json(['message' => 'التواريخ المختارة تتداخل مع حجز مقبول بالفعل.'], 409);
            }

            // تحديث التواريخ والمبلغ
            $booking->start_date = $request->start_date;
            $booking->end_date = $request->end_date;
            $booking->days_count = $days;
            $booking->total_amount = $newTotal;
        }

        $allowed = ['phone_number', 'full_Name'];
        foreach ($allowed as $field) {
            if ($request->filled($field)) {
                $booking->{$field} = $request->{$field};
            }
        }

        $booking->save();

        return response()->json([
            'message' => 'تم تحديث الحجز بنجاح.',
            'booking' => $booking
        ]);
    }
}
