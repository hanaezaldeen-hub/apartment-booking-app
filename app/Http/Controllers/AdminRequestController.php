<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminRequestController extends Controller
{


    public function index()
    {

       $total_users = User::count();
        $pending_count = User::where('status', 'pending')->count();
        // تشمل حالات القبول (approved, active)
        $approved_count = User::whereIn('status', ['active', 'approved'])->count();

        $pendingRequests = User::where('status', 'pending')
                               ->latest()
                               ->paginate(10, ['*'], 'pending_page');


        $processedRequests = User::whereIn('status', ['approved', 'rejected', 'active'])
                                 ->latest()
                                 ->paginate(10, ['*'], 'processed_page'); // اسم صفحة مخصص آخر

        return view('admin.requests', compact(
            'pendingRequests',
            'processedRequests',
            'total_users',
            'pending_count',
            'approved_count'
        ));

    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'approved']);

        return redirect()->back()->with('success', 'تمت الموافقة على العضو ' . $user->first_name . ' بنجاح.');

    $defaultAmount = 100000;
    $user->addBalance($defaultAmount);

    return redirect()->back()->with('success', 'تم قبول المستخدم وإضافة رصيد افتراضي');

    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'rejected']);

        return redirect()->back()->with('error', 'تم رفض طلب العضو ' . $user->first_name . '.');
    }
}
