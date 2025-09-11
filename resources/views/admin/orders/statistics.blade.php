@extends('admin.layouts.main')

@section('title', 'إحصائيات الطلبات')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">إحصائيات الطلبات</h5>
                                <p class="text-muted mb-0">تحليل شامل لبيانات الطلبات</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters Card -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">تصفية الإحصائيات</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('admin.orders.statistics') }}">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label text-gray-600">من تاريخ</label>
                                            <input type="date" name="date_from" class="form-control"
                                                value="{{ $filters['date_from'] ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label text-gray-600">إلى تاريخ</label>
                                            <input type="date" name="date_to" class="form-control"
                                                value="{{ $filters['date_to'] ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label text-gray-600">حالة الطلب</label>
                                            <select name="status" class="form-control">
                                                <option value="">جميع الحالات</option>
                                                <option value="pending"
                                                    {{ ($filters['status'] ?? '') == 'pending' ? 'selected' : '' }}>في
                                                    الانتظار</option>
                                                <option value="confirmed"
                                                    {{ ($filters['status'] ?? '') == 'confirmed' ? 'selected' : '' }}>مؤكد
                                                </option>
                                                <option value="preparing"
                                                    {{ ($filters['status'] ?? '') == 'preparing' ? 'selected' : '' }}>قيد
                                                    التحضير</option>
                                                <option value="ready"
                                                    {{ ($filters['status'] ?? '') == 'ready' ? 'selected' : '' }}>جاهز
                                                </option>
                                                <option value="delivered"
                                                    {{ ($filters['status'] ?? '') == 'delivered' ? 'selected' : '' }}>تم
                                                    التسليم</option>
                                                <option value="cancelled"
                                                    {{ ($filters['status'] ?? '') == 'cancelled' ? 'selected' : '' }}>ملغي
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label text-gray-600">نوع الطلب</label>
                                            <select name="order_type" class="form-control">
                                                <option value="">جميع الأنواع</option>
                                                <option value="delivery"
                                                    {{ ($filters['order_type'] ?? '') == 'delivery' ? 'selected' : '' }}>
                                                    توصيل</option>
                                                <option value="pickup"
                                                    {{ ($filters['order_type'] ?? '') == 'pickup' ? 'selected' : '' }}>
                                                    استلام</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-filter"></i>
                                            تطبيق التصفية
                                        </button>
                                        <a href="{{ route('admin.orders.statistics') }}" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-sync-alt"></i>
                                            إعادة تعيين
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- إحصائيات سريعة -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        إجمالي الطلبات
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($statistics['total_orders'] ?? 0) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        إجمالي الإيرادات
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($statistics['total_revenue'] ?? 0, 2) }} ج.م
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        متوسط قيمة الطلب
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($statistics['average_order_value'] ?? 0, 2) }} ج.م
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        الطلبات المكتملة
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($statistics['completed_orders'] ?? 0) }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Orders by Status -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">الطلبات حسب الحالة</h6>
                        </div>
                        <div class="card-body">
                            @if (isset($statistics['orders_by_status']) && count($statistics['orders_by_status']) > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>الحالة</th>
                                                <th>العدد</th>
                                                <th>النسبة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($statistics['orders_by_status'] as $status => $count)
                                                <tr>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $status == 'delivered' ? 'success' : ($status == 'cancelled' ? 'danger' : 'warning') }}">
                                                            {{ $status == 'pending'
                                                                ? 'في الانتظار'
                                                                : ($status == 'confirmed'
                                                                    ? 'مؤكد'
                                                                    : ($status == 'preparing'
                                                                        ? 'قيد التحضير'
                                                                        : ($status == 'ready'
                                                                            ? 'جاهز'
                                                                            : ($status == 'delivered'
                                                                                ? 'تم التسليم'
                                                                                : 'ملغي')))) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $count }}</td>
                                                    <td>{{ $statistics['total_orders'] > 0 ? round(($count / $statistics['total_orders']) * 100, 1) : 0 }}%
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="fas fa-chart-pie fa-3x mb-3"></i>
                                    <p>لا توجد بيانات</p>
                                    <p class="text-sm">لا توجد طلبات في الفترة المحددة</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Orders by Type -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">الطلبات حسب النوع</h6>
                        </div>
                        <div class="card-body">
                            @if (isset($statistics['orders_by_type']) && count($statistics['orders_by_type']) > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>النوع</th>
                                                <th>العدد</th>
                                                <th>النسبة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($statistics['orders_by_type'] as $type => $count)
                                                <tr>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $type == 'delivery' ? 'primary' : 'info' }}">
                                                            {{ $type == 'delivery' ? 'توصيل' : 'استلام' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $count }}</td>
                                                    <td>{{ $statistics['total_orders'] > 0 ? round(($count / $statistics['total_orders']) * 100, 1) : 0 }}%
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="fas fa-chart-bar fa-3x mb-3"></i>
                                    <p>لا توجد بيانات</p>
                                    <p class="text-sm">لا توجد طلبات في الفترة المحددة</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">أحدث الطلبات</h6>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">
                                عرض الكل
                            </a>
                        </div>
                        <div class="card-body">
                            @if (isset($statistics['recent_orders']) && count($statistics['recent_orders']) > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>رقم الطلب</th>
                                                <th>العميل</th>
                                                <th>النوع</th>
                                                <th>الحالة</th>
                                                <th>المبلغ</th>
                                                <th>التاريخ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($statistics['recent_orders'] as $order)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('admin.orders.show', $order) }}"
                                                            class="text-primary">
                                                            #{{ $order->order_number }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $order->customer_name }}</td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $order->order_type == 'delivery' ? 'primary' : 'info' }}">
                                                            {{ $order->order_type == 'delivery' ? 'توصيل' : 'استلام' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                                                            {{ $order->status == 'pending'
                                                                ? 'في الانتظار'
                                                                : ($order->status == 'confirmed'
                                                                    ? 'مؤكد'
                                                                    : ($order->status == 'preparing'
                                                                        ? 'قيد التحضير'
                                                                        : ($order->status == 'ready'
                                                                            ? 'جاهز'
                                                                            : ($order->status == 'delivered'
                                                                                ? 'تم التسليم'
                                                                                : 'ملغي')))) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ number_format($order->total_amount, 2) }} ج.م</td>
                                                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="fas fa-clock fa-3x mb-3"></i>
                                    <p>لا توجد طلبات حديثة</p>
                                    <p class="text-sm">لا توجد طلبات في الفترة المحددة</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .border-left-primary {
            border-left: 0.25rem solid #4e73df !important;
        }

        .border-left-success {
            border-left: 0.25rem solid #1cc88a !important;
        }

        .border-left-info {
            border-left: 0.25rem solid #36b9cc !important;
        }

        .border-left-warning {
            border-left: 0.25rem solid #f6c23e !important;
        }

        .text-xs {
            font-size: 0.7rem;
        }

        .text-gray-300 {
            color: #dddfeb !important;
        }

        .text-gray-600 {
            color: #858796 !important;
        }

        .text-gray-800 {
            color: #5a5c69 !important;
        }

        /* Page Headers */
        .h3 {
            font-size: 1.75rem;
            font-weight: 400;
            line-height: 1.2;
        }

        /* Cards */
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
            border: 1px solid #e3e6f0;
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }

        /* Buttons */
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.35rem;
        }

        /* Tables */
        .table th {
            background-color: #f8f9fc;
            border-top: none;
            font-weight: 600;
            color: #5a5c69;
        }

        /* Forms */
        .form-control {
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
        }

        .form-control:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        /* Badges */
        .badge {
            font-size: 0.75em;
            font-weight: 600;
        }

        .badge-success {
            background-color: #1cc88a;
        }

        .badge-warning {
            background-color: #f6c23e;
        }

        .badge-danger {
            background-color: #e74a3b;
        }

        .badge-info {
            background-color: #36b9cc;
        }

        .badge-primary {
            background-color: #4e73df;
        }
    </style>
@endpush
