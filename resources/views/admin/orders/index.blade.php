@extends('admin.layouts.main')

@section('title', 'إدارة الطلبات')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">إدارة الطلبات</h5>
                                <p class="text-muted mb-0">قائمة جميع الطلبات</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            @if (auth('admin')->user()->can('orders.create'))
                                <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
                                    <i class="ti ti-plus"></i> إنشاء طلب جديد
                                </a>
                            @endif
                            @if (auth('admin')->user()->can('orders.quick_create'))
                                <a href="{{ route('admin.orders.quick-create') }}" class="btn btn-success">
                                    <i class="ti ti-bolt"></i> إضافة طلب سريع
                                </a>
                            @endif
                            @if (auth('admin')->user()->can('orders.statistics'))
                                <a href="{{ route('admin.orders.statistics') }}" class="btn btn-info">
                                    <i class="ti ti-chart-bar"></i> الإحصائيات
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">فلاتر البحث</h5>
                        </div>
                        <div class="card-body">

                            <form method="GET" action="{{ route('admin.orders.index') }}">
                                <div class="row">
                                    <div class="col-md-2">
                                        <select name="status" class="form-control">
                                            <option value="">جميع الحالات</option>
                                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                                في
                                                الانتظار</option>
                                            <option value="confirmed"
                                                {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                                                مؤكد</option>
                                            <option value="preparing"
                                                {{ request('status') == 'preparing' ? 'selected' : '' }}>
                                                قيد التحضير</option>
                                            <option value="out_for_delivery"
                                                {{ request('status') == 'out_for_delivery' ? 'selected' : '' }}>في الطريق
                                            </option>
                                            <option value="delivered"
                                                {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                                تم التسليم</option>
                                            <option value="cancelled"
                                                {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                                ملغي</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select name="order_type" class="form-control">
                                            <option value="">جميع الأنواع</option>
                                            <option value="individual"
                                                {{ request('order_type') == 'individual' ? 'selected' : '' }}>
                                                منتجات فردية
                                            </option>
                                            <option value="box" {{ request('order_type') == 'box' ? 'selected' : '' }}>
                                                بوكس
                                            </option>
                                            <option value="subscription"
                                                {{ request('order_type') == 'subscription' ? 'selected' : '' }}>اشتراك
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="date" name="date_from" class="form-control"
                                            value="{{ request('date_from') }}" placeholder="من تاريخ">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="date" name="date_to" class="form-control"
                                            value="{{ request('date_to') }}" placeholder="إلى تاريخ">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" name="customer_name" class="form-control"
                                            value="{{ request('customer_name') }}" placeholder="اسم العميل">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" name="customer_phone" class="form-control"
                                            value="{{ request('customer_phone') }}" placeholder="رقم الهاتف">
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> بحث
                                        </button>
                                        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> مسح الفلاتر
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Orders Table Card -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">قائمة الطلبات</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>رقم الطلب</th>
                                                <th>العميل</th>
                                                <th>نوع الطلب</th>
                                                <th>الحالة</th>
                                                <th>المجموع</th>
                                                <th>تاريخ الطلب</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($orders as $order)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $order->order_number }}</strong>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $order->customer_name }}</strong><br>
                                                            <small class="text-muted">{{ $order->customer_phone }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <span class="badge badge-{{ $order->order_type }} me-2"
                                                                style="color: #fff !important; background-color: {{ $order->order_type == 'individual' ? '#6f42c1' : ($order->order_type == 'box' ? '#fd7e14' : ($order->order_type == 'subscription' ? '#20c997' : ($order->order_type == 'delivery' ? '#0d6efd' : '#6c757d'))) }} !important;">{{ $order->order_type_name_ar }}</span>
                                                            @if (auth('admin')->user()->can('orders.update_type') && $order->status == 'pending')
                                                                <form method="POST"
                                                                    action="{{ route('admin.orders.update-type', $order) }}"
                                                                    style="display: inline;">
                                                                    @csrf
                                                                    <select name="order_type"
                                                                        class="form-control form-control-sm"
                                                                        onchange="this.form.submit()"
                                                                        style="width: auto; min-width: 120px;">
                                                                        <option value="{{ $order->order_type }}" selected>
                                                                            {{ $order->order_type_name_ar }}</option>
                                                                        <option value="individual">منتجات فردية</option>
                                                                        <option value="box">بوكس</option>
                                                                        <option value="subscription">اشتراك</option>
                                                                        <option value="delivery">توصيل</option>
                                                                        <option value="pickup">استلام</option>
                                                                    </select>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <span
                                                                class="badge badge-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : ($order->status == 'pending' ? 'warning' : ($order->status == 'confirmed' ? 'primary' : ($order->status == 'preparing' ? 'info' : 'secondary')))) }} me-2"
                                                                style="color: {{ $order->status == 'warning' ? '#212529' : '#fff' }} !important; background-color: {{ $order->status == 'delivered' ? '#28a745' : ($order->status == 'cancelled' ? '#dc3545' : ($order->status == 'pending' ? '#ffc107' : ($order->status == 'confirmed' ? '#007bff' : ($order->status == 'preparing' ? '#17a2b8' : '#6c757d')))) }} !important;">
                                                                {{ $order->status_name_ar }}
                                                            </span>
                                                            @if (auth('admin')->user()->can('orders.update_status') &&
                                                                    $order->status != 'cancelled' &&
                                                                    $order->status != 'delivered')
                                                                <form method="POST"
                                                                    action="{{ route('admin.orders.update-status', $order) }}"
                                                                    style="display: inline;">
                                                                    @csrf
                                                                    <select name="status"
                                                                        class="form-control form-control-sm"
                                                                        onchange="this.form.submit()"
                                                                        style="width: auto; min-width: 120px;">
                                                                        <option value="{{ $order->status }}" selected>
                                                                            {{ $order->status_name_ar }}</option>
                                                                        @if ($order->status == 'pending')
                                                                            <option value="confirmed">مؤكد</option>
                                                                            <option value="cancelled">ملغي</option>
                                                                        @elseif($order->status == 'confirmed')
                                                                            <option value="preparing">قيد التحضير</option>
                                                                            <option value="cancelled">ملغي</option>
                                                                        @elseif($order->status == 'preparing')
                                                                            <option value="out_for_delivery">في الطريق
                                                                            </option>
                                                                            <option value="cancelled">ملغي</option>
                                                                        @elseif($order->status == 'out_for_delivery')
                                                                            <option value="delivered">تم التسليم</option>
                                                                        @endif
                                                                    </select>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <strong>{{ number_format($order->total_amount, 2) }} ج.م</strong>
                                                    </td>
                                                    <td>
                                                        {{ $order->created_at->format('Y-m-d H:i') }}
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            @if (auth('admin')->user()->can('orders.view'))
                                                                <a href="{{ route('admin.orders.show', $order) }}"
                                                                    class="btn btn-sm btn-info" title="عرض">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            @endif
                                                            @if (auth('admin')->user()->can('orders.edit') && $order->can_be_modified)
                                                                <a href="{{ route('admin.orders.edit', $order) }}"
                                                                    class="btn btn-sm btn-warning" title="تعديل">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                            @endif
                                                            @if (auth('admin')->user()->can('orders.print'))
                                                                <a href="{{ route('admin.orders.print', $order) }}"
                                                                    class="btn btn-sm btn-secondary" title="طباعة"
                                                                    target="_blank">
                                                                    <i class="fas fa-print"></i>
                                                                </a>
                                                            @endif
                                                            @if (auth('admin')->user()->can('orders.update_status') && $order->can_be_cancelled)
                                                                <button type="button" class="btn btn-sm btn-danger"
                                                                    onclick="cancelOrder({{ $order->id }})"
                                                                    title="إلغاء">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">لا توجد طلبات</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>

    <!-- Modal لتحديث حالة الطلب -->
    <div class="modal fade" id="statusModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تحديث حالة الطلب</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="statusForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="status">الحالة الجديدة</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="pending">في الانتظار</option>
                                <option value="confirmed">مؤكد</option>
                                <option value="preparing">قيد التحضير</option>
                                <option value="out_for_delivery">في الطريق</option>
                                <option value="delivered">تم التسليم</option>
                                <option value="cancelled">ملغي</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        /* Badge Colors - Important to override existing styles */
        .badge {
            display: inline-block !important;
            padding: 0.25em 0.4em !important;
            font-size: 75% !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            text-align: center !important;
            white-space: nowrap !important;
            vertical-align: baseline !important;
            border-radius: 0.25rem !important;
        }

        .badge-info {
            color: #fff !important;
            background-color: #17a2b8 !important;
        }

        .badge-success {
            color: #fff !important;
            background-color: #28a745 !important;
        }

        .badge-warning {
            color: #212529 !important;
            background-color: #ffc107 !important;
        }

        .badge-danger {
            color: #fff !important;
            background-color: #dc3545 !important;
        }

        .badge-primary {
            color: #fff !important;
            background-color: #007bff !important;
        }

        .badge-secondary {
            color: #fff !important;
            background-color: #6c757d !important;
        }

        /* Order Type Badge Colors */
        .badge-individual {
            color: #fff !important;
            background-color: #6f42c1 !important;
        }

        .badge-box {
            color: #fff !important;
            background-color: #fd7e14 !important;
        }

        .badge-subscription {
            color: #fff !important;
            background-color: #20c997 !important;
        }

        .badge-delivery {
            color: #fff !important;
            background-color: #0d6efd !important;
        }

        .badge-pickup {
            color: #fff !important;
            background-color: #6c757d !important;
        }

        /* Button Colors */
        .btn-info {
            color: #fff !important;
            background-color: #17a2b8 !important;
            border-color: #17a2b8 !important;
        }

        .btn-warning {
            color: #212529 !important;
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
        }

        .btn-secondary {
            color: #fff !important;
            background-color: #6c757d !important;
            border-color: #6c757d !important;
        }

        .btn-danger {
            color: #fff !important;
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
        }

        .btn-primary {
            color: #fff !important;
            background-color: #007bff !important;
            border-color: #007bff !important;
        }

        .btn-success {
            color: #fff !important;
            background-color: #28a745 !important;
            border-color: #28a745 !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        function cancelOrder(orderId) {
            if (confirm('هل أنت متأكد من إلغاء هذا الطلب؟')) {
                $('#statusForm').attr('action', `/admin/orders/${orderId}/update-status`);
                $('#status').val('cancelled');
                $('#statusModal').modal('show');
            }
        }

        $(document).ready(function() {
            // تحديث حالة الطلب من Modal
            $('#statusForm').submit(function(e) {
                e.preventDefault();

                const form = $(this);
                const url = form.attr('action');
                const data = form.serialize();

                $.post(url, data)
                    .done(function(response) {
                        location.reload();
                    })
                    .fail(function(xhr) {
                        alert('حدث خطأ: ' + xhr.responseJSON.message);
                    });
            });
        });
    </script>
@endpush
