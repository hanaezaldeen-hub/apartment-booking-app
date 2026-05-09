<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - إدارة الطلبات</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body { background-color: #f4f6f9; font-family: 'Tajawal', sans-serif; color: #495057; }
        .main-card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); overflow: hidden; margin-bottom: 30px; }
        .card-header { background-color: #fff; padding: 20px 25px; border-bottom: 1px solid #eee; }
        .table th { background-color: #f8f9fa; font-size: 0.85rem; color: #6c757d; font-weight: 600; }
        .table td { vertical-align: middle; padding: 15px; }
        .status-badge { padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 500; }
        .status-approved { background-color: #d3f9d8; color: #2b8a3e; }
        .status-rejected { background-color: #ffe3e3; color: #c92a2a; }
        .btn-action { border-radius: 8px; padding: 6px 12px; display: flex; align-items: center; gap: 5px; transition: 0.2s; }
        .btn-action:hover { transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">

            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center mb-4 shadow-sm border-0">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center mb-4 shadow-sm border-0">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> {{ session('error') }}
                </div>
            @endif

            <div class="card main-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 fw-bold text-primary"><i class="bi bi-hourglass-split me-2"></i>طلبات التسجيل الجديدة</h5>
                        <p class="mb-0 text-muted small">هذه الطلبات بانتظار اتخاذ قرارك</p>
                    </div>
                    <span class="badge bg-primary rounded-pill">{{ $pendingRequests->count() }} طلب</span>
                </div>
                <div class="card-body p-0">
                    @if($pendingRequests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>الاسم الكامل</th>
                                    <th>رقم الهاتف</th>
                                    <th>تاريخ التسجيل</th>
                                    <th class="text-center">الإجراء المطلوب</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingRequests as $req)
                                <tr>
                                    <td class="fw-bold">{{ $req->first_name }} {{ $req->last_name }}</td>
                                    <td dir="ltr" class="text-end">{{ $req->phone_number }}</td>
                                    <td>{{ $req->created_at->diffForHumans() }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <form action="{{ route('admin.requests.approve', $req->id) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-success btn-action border-0">
                                                    <i class="bi bi-check-lg"></i> قبول
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.requests.reject', $req->id) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-danger btn-action border-0">
                                                    <i class="bi bi-x-lg"></i> رفض
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <div class="text-center py-4 text-muted">لا توجد طلبات معلقة حالياً</div>
                    @endif
                </div>
            </div>

            <div class="card main-card mt-5">
                <div class="card-header bg-light">
                    <h5 class="mb-0 fw-bold text-secondary"><i class="bi bi-clock-history me-2"></i>سجل الطلبات المعالجة</h5>
                </div>
                <div class="card-body p-0">
                    @if($processedRequests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>الاسم الكامل</th>
                                    <th>رقم الهاتف</th>
                                    <th>الحالة</th>
                                    <th>تاريخ المعالجة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($processedRequests as $history)
                                <tr>
                                    <td>{{ $history->first_name }} {{ $history->last_name }}</td>
                                    <td dir="ltr" class="text-end text-muted">{{ $history->phone_number }}</td>
                                    <td>
                                        @if($history->status == 'approved')
                                            <span class="status-badge status-approved"><i class="bi bi-check-circle me-1"></i> مقبول</span>
                                        @else
                                            <span class="status-badge status-rejected"><i class="bi bi-x-circle me-1"></i> مرفوض</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $history->updated_at->format('Y-m-d H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <div class="text-center py-4 text-muted">لا يوجد سجل للعمليات السابقة</div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>