<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | إدارة الطلبات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { /* متغيرات التصميم */
            --primary-color: #435ebe; --secondary-color: #f2f7ff; --sidebar-width: 280px;
        }
        body { background-color: #f2f7ff; font-family: 'Tajawal', sans-serif; overflow-x: hidden; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; right: 0; background: #fff; box-shadow: -5px 0 20px rgba(0,0,0,0.05); z-index: 1000; padding: 2rem; }
        .sidebar .brand { font-size: 1.5rem; font-weight: 800; color: var(--primary-color); margin-bottom: 3rem; display: block; text-decoration: none; }
        .nav-link { color: #607080; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; font-weight: 500; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: var(--primary-color); color: #fff; }
        .nav-link i { width: 20px; text-align: center; }
        .main-content { margin-right: var(--sidebar-width); padding: 2rem; }
        .stat-card { background: #fff; border-radius: 16px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); display: flex; align-items: center; gap: 20px; border: none; }
        .stat-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .bg-icon-primary { background: #e6eaff; color: var(--primary-color); }
        .bg-icon-success { background: #e0f9f0; color: #198754; }
        .bg-icon-warning { background: #fff8e1; color: #ffc107; }
        .table-card { background: white; border-radius: 16px; box-shadow: 0 5px 15px rgba(0,0,0,0.03); padding: 25px; border: none; margin-bottom: 30px; }
        .table thead th { background: #f8f9fa; border-bottom: none; color: #607080; font-weight: 600; padding: 15px; }
        .table tbody td { vertical-align: middle; padding: 15px; color: #444; }
        .img-avatar { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #eee; }
        .img-id { width: 60px; height: 40px; border-radius: 6px; object-fit: cover; cursor: pointer; transition: 0.2s; }
        .img-id:hover { transform: scale(1.5); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .badge-custom { padding: 8px 12px; border-radius: 30px; font-size: 0.8em; font-weight: 600; }
        .badge-pending { background: #fff8e1; color: #ffc107; }
        .badge-approved { background: #e0f9f0; color: #198754; }
        .badge-rejected { background: #fee2e2; color: #dc3545; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="#" class="brand"><i class="fas fa-shield-alt me-2"></i> لوحة الإدارة</a>
        <nav class="nav flex-column">
            <a href="#" class="nav-link active"><i class="fas fa-home"></i> الرئيسية</a>
            <a href="#" class="nav-link"><i class="fas fa-users"></i> كل المستخدمين</a>
            <a href="#" class="nav-link"><i class="fas fa-cog"></i> الإعدادات</a>
            
            <form action="{{ route('admin.logout') }}" method="POST" class="mt-5">
                @csrf
                <button class="nav-link w-100 text-start text-danger bg-transparent border-0"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        
        <div class="row mb-5">
            <div class="col-12 mb-4">
                <h3 class="fw-bold text-dark">نظرة عامة</h3>
                <p class="text-muted">آخر تحديثات طلبات التسجيل.</p>
                @if(session('success'))
                    <div class="alert alert-success shadow-sm border-0 mt-3"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
                @endif
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon bg-icon-warning"><i class="fas fa-clock"></i></div>
                    <div><h6 class="text-muted mb-1">قيد الانتظار</h6><h3 class="fw-bold m-0">{{ $pending_count ?? 0 }}</h3></div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon bg-icon-success"><i class="fas fa-check-circle"></i></div>
                    <div><h6 class="text-muted mb-1">تم القبول</h6><h3 class="fw-bold m-0">{{ $approved_count ?? 0 }}</h3></div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="stat-icon bg-icon-primary"><i class="fas fa-users"></i></div>
                    <div><h6 class="text-muted mb-1">إجمالي المستخدمين</h6><h3 class="fw-bold m-0">{{ $total_users ?? 0 }}</h3></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="table-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-warning m-0"><i class="fas fa-exclamation-triangle me-2"></i> طلبات قيد الانتظار</h5>
                        <span class="badge bg-warning text-dark p-2 rounded-3">{{ $pendingRequests->total() }} طلب</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>المستخدم (صورة البروفايل)</th>
                                    <th>رقم الهاتف</th>
                                    <th>صورة البطاقة</th>
                                    <th>تاريخ الطلب</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingRequests as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            
                                            @php
                                                $path = $user->profile_image_path;
                                                $cleanProfilePath = null;
                                                
                                                if ($path) {
                                                    // تنظيف المسار لجعله صالحاً لـ asset('storage/...')
                                                    $cleanProfilePath = str_replace(['storage/', 'app/public/', 'private/public/'], '', $path);
                                                    $cleanProfilePath = ltrim($cleanProfilePath, '/');
                                                }
                                            @endphp

                                            @if($cleanProfilePath)
                                             <a href="{{ asset('storage/' . $cleanProfilePath) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $cleanProfilePath) }}" class="img-avatar" alt="Profile Image">
                                            </a>
                                            @else
                                                <div class="img-avatar d-flex align-items-center justify-content-center bg-light text-muted"><i class="fas fa-user"></i></div>
                                            @endif
                                            
                                            <span class="fw-bold text-dark">{{ $user->first_name }}</span>
                                        </div>
                                    </td>
                                    <td dir="ltr" class="text-end">{{ $user->phone_number }}</td>
                                    
                                    <td>
                                        @php
                                            $path_id = $user->id_card_image_path; 
                                            $cleanIdCardPath = null;
                                            
                                            if ($path_id) {
                                                // تنظيف المسار لجعله صالحاً لـ asset('storage/...')
                                                $cleanIdCardPath = str_replace(['storage/', 'app/public/', 'private/public/'], '', $path_id);
                                                $cleanIdCardPath = ltrim($cleanIdCardPath, '/');
                                            }
                                        @endphp
                                        
                                        @if($cleanIdCardPath)
                                            <a href="{{ asset('storage/' . $cleanIdCardPath) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $cleanIdCardPath) }}" class="img-id shadow-sm" alt="ID Card">
                                            </a>
                                        @else
                                            <span class="text-muted small">--</span>
                                        @endif
                                    </td>
                                    
                                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            {{-- زر القبول (صحيح) --}}
                                            <form action="{{ route('admin.requests.approve', $user->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm rounded-3" title="قبول"><i class="fas fa-check"></i></button>
                                            </form>
                                            {{-- زر الرفض (تم التأكد من استخدامه لـ DELETE) --}}
                                            <form action="{{ route('admin.requests.reject', $user->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm rounded-3" title="رفض"><i class="fas fa-times"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">لا توجد طلبات جديدة بانتظار المراجعة.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $pendingRequests->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="table-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-primary m-0"><i class="fas fa-history me-2"></i> سجل الطلبات المعالجة</h5>
                        <span class="badge bg-primary text-white p-2 rounded-3">{{ $processedRequests->total() }} طلب</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>المستخدم (صورة البروفايل)</th>
                                    <th>رقم الهاتف</th>
                                    <th>صورة البطاقة</th>
                                    <th>الحالة</th>
                                    <th>تاريخ المعالجة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($processedRequests as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            
                                            @php
                                                $path = $user->profile_image_path; 
                                                $cleanProfilePath = null;
                                                
                                                if ($path) {
                                                    $cleanProfilePath = str_replace(['storage/', 'app/public/', 'private/public/'], '', $path);
                                                    $cleanProfilePath = ltrim($cleanProfilePath, '/');
                                                }
                                            @endphp

                                            @if($cleanProfilePath)
                                                <img src="{{ asset('storage/' . $cleanProfilePath) }}" class="img-avatar" alt="Profile Image">
                                            @else
                                                <div class="img-avatar d-flex align-items-center justify-content-center bg-light text-muted"><i class="fas fa-user"></i></div>
                                            @endif
                                            
                                            <span class="fw-bold text-dark">{{ $user->first_name }}</span>
                                        </div>
                                    </td>
                                    <td dir="ltr" class="text-end">{{ $user->phone_number }}</td>
                                    
                                    <td>
                                        @php
                                            $path_id = $user->id_card_image_path; 
                                            $cleanIdCardPath = null;
                                            
                                            if ($path_id) {
                                                $cleanIdCardPath = str_replace(['storage/', 'app/public/', 'private/public/'], '', $path_id);
                                                $cleanIdCardPath = ltrim($cleanIdCardPath, '/');
                                            }
                                        @endphp

                                        @if($cleanIdCardPath)
                                            <a href="{{ asset('storage/' . $cleanIdCardPath) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $cleanIdCardPath) }}" class="img-id shadow-sm" alt="ID Card">
                                            </a>
                                        @else
                                            <span class="text-muted small">--</span>
                                        @endif
                                    </td>
                                    
                                    <td>
                                        @if($user->status == 'active' || $user->status == 'approved')
                                            <span class="badge-custom badge-approved"><i class="fas fa-check-circle me-1"></i> تم القبول</span>
                                        @else
                                            <span class="badge-custom badge-rejected"><i class="fas fa-times-circle me-1"></i> مرفوض</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->updated_at->format('Y-m-d') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">لم يتم التعامل مع أي طلب بعد.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $processedRequests->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>