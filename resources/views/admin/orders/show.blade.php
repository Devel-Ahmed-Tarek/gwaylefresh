@extends('admin.layouts.main')

@section('title', 'تفاصيل الطلب - ' . $order->order_number)

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">تفاصيل الطلب - {{ $order->order_number }}</h5>
                                <p class="text-muted mb-0">عرض تفاصيل الطلب</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-right"></i> العودة للقائمة
                            </a>
                            @if ($order->can_be_modified)
                                <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-warning">
                                    <i class="ti ti-edit"></i> تعديل
                                </a>
                            @endif
                            <a href="{{ route('admin.orders.print', $order) }}" class="btn btn-info" target="_blank">
                                <i class="ti ti-printer"></i> طباعة
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Details Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">معلومات الطلب</h5>
                        </div>
                        <div class="card-body">

                            <div class="row">
                                <!-- معلومات الطلب -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>معلومات الطلب</h5>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>رقم الطلب:</strong></td>
                                                    <td>{{ $order->order_number }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>نوع الطلب:</strong></td>
                                                    <td>
                                                        <span
                                                            class="badge badge-info">{{ $order->order_type_name_ar }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>نوع التوصيل:</strong></td>
                                                    <td>{{ $order->delivery_type_name_ar }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>الحالة:</strong></td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                                                            {{ $order->status_name_ar }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>حالة الدفع:</strong></td>
                                                    <td>
                                                        <span
                                                            class="badge badge-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                                            {{ $order->payment_status_name_ar }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>تاريخ الطلب:</strong></td>
                                                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                                </tr>
                                                @if ($order->delivery_date)
                                                    <tr>
                                                        <td><strong>تاريخ التوصيل:</strong></td>
                                                        <td>{{ $order->delivery_date->format('Y-m-d') }}</td>
                                                    </tr>
                                                @endif
                                                @if ($order->delivery_time)
                                                    <tr>
                                                        <td><strong>وقت التوصيل:</strong></td>
                                                        <td>{{ $order->delivery_time }}</td>
                                                    </tr>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- معلومات العميل -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>معلومات العميل</h5>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>اسم العميل:</strong></td>
                                                    <td>{{ $order->customer_name }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>رقم الهاتف:</strong></td>
                                                    <td>{{ $order->customer_phone }}</td>
                                                </tr>
                                                @if ($order->user)
                                                    <tr>
                                                        <td><strong>المستخدم:</strong></td>
                                                        <td>{{ $order->user->name }}</td>
                                                    </tr>
                                                @endif
                                                @if ($order->deliveryZone)
                                                    <tr>
                                                        <td><strong>منطقة التوصيل:</strong></td>
                                                        <td>{{ $order->deliveryZone->name_ar }}</td>
                                                    </tr>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- عنوان التوصيل -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>عنوان التوصيل</h5>
                                        </div>
                                        <div class="card-body">
                                            <p>{{ is_array($order->delivery_address) ? json_encode($order->delivery_address, JSON_UNESCAPED_UNICODE) : $order->delivery_address }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- عناصر الطلب -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>عناصر الطلب</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>المنتج/البوكس</th>
                                                            <th>الكمية</th>
                                                            <th>الوحدة</th>
                                                            <th>سعر الوحدة</th>
                                                            <th>المجموع</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($order->orderItems as $item)
                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <strong>{{ $item->item_name }}</strong>
                                                                        @if ($item->product)
                                                                            <br><small class="text-muted">منتج</small>
                                                                        @elseif($item->box)
                                                                            <br><small class="text-muted">بوكس</small>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                                <td>{{ $item->quantity }}</td>
                                                                <td>{{ $item->unit }}</td>
                                                                <td>{{ number_format($item->unit_price, 2) }} ج.م</td>
                                                                <td>{{ number_format($item->total_price, 2) }} ج.م</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ملخص الطلب -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>ملخص الطلب</h5>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>المجموع الفرعي:</strong></td>
                                                    <td>{{ number_format($order->subtotal, 2) }} ج.م</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>رسوم التوصيل:</strong></td>
                                                    <td>{{ number_format($order->delivery_fee, 2) }} ج.م</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>الخصم:</strong></td>
                                                    <td>{{ number_format($order->discount_amount, 2) }} ج.م</td>
                                                </tr>
                                                <tr class="table-primary">
                                                    <td><strong>المجموع الإجمالي:</strong></td>
                                                    <td><strong>{{ number_format($order->total_amount, 2) }} ج.م</strong>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- ملاحظات -->
                                @if ($order->notes)
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>ملاحظات</h5>
                                            </div>
                                            <div class="card-body">
                                                <p>{{ $order->notes }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- تحديث حالة الطلب -->
                            @if ($order->can_be_modified || $order->status == 'preparing' || $order->status == 'out_for_delivery')
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>تحديث حالة الطلب</h5>
                                            </div>
                                            <div class="card-body">
                                                <form method="POST"
                                                    action="{{ route('admin.orders.update-status', $order) }}">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <select name="status" class="form-control" required>
                                                                <option value="pending"
                                                                    {{ $order->status == 'pending' ? 'selected' : '' }}>في
                                                                    الانتظار</option>
                                                                <option value="confirmed"
                                                                    {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                                                                    مؤكد
                                                                </option>
                                                                <option value="preparing"
                                                                    {{ $order->status == 'preparing' ? 'selected' : '' }}>
                                                                    قيد
                                                                    التحضير</option>
                                                                <option value="out_for_delivery"
                                                                    {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>
                                                                    في الطريق</option>
                                                                <option value="delivered"
                                                                    {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                                                    تم
                                                                    التسليم</option>
                                                                <option value="cancelled"
                                                                    {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                                                    ملغي
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fas fa-save"></i> تحديث الحالة
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
        </div>
    </section>
@endsection
