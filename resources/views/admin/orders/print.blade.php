@extends('admin.layouts.main')

@section('title', 'طباعة الطلب')

@section('content')
    <div class="pc-container">
        <div class="pc-content">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">طباعة الطلب - {{ $order->order_number }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Print Content -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <!-- Print Button -->
                            <div class="text-end mb-3">
                                <button onclick="window.print()" class="btn btn-primary">
                                    <i class="ti ti-printer"></i> طباعة
                                </button>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left"></i> العودة
                                </a>
                            </div>

                            <!-- Order Details -->
                            <div class="row">
                                <div class="col-md-6">
                                    <h4>معلومات الطلب</h4>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>رقم الطلب:</strong></td>
                                            <td>{{ $order->order_number }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>تاريخ الطلب:</strong></td>
                                            <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>نوع الطلب:</strong></td>
                                            <td>{{ $order->order_type_name_ar ?? 'نوع غير محدد' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>نوع التوصيل:</strong></td>
                                            <td>{{ $order->delivery_type_name_ar ?? 'نوع غير محدد' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>الحالة:</strong></td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                                                    {{ $order->status_name_ar ?? 'حالة غير محددة' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h4>معلومات العميل</h4>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>اسم العميل:</strong></td>
                                            <td>{{ $order->customer_name ?? 'عميل غير محدد' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>رقم الهاتف:</strong></td>
                                            <td>{{ $order->customer_phone ?? 'غير محدد' }}</td>
                                        </tr>
                                        @if ($order->deliveryZone)
                                            <tr>
                                                <td><strong>منطقة التوصيل:</strong></td>
                                                <td>{{ $order->deliveryZone->name_ar ?? 'منطقة غير محددة' }}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td><strong>عنوان التوصيل:</strong></td>
                                            <td>{{ is_array($order->delivery_address) ? json_encode($order->delivery_address, JSON_UNESCAPED_UNICODE) : $order->delivery_address ?? 'عنوان غير محدد' }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h4>عناصر الطلب</h4>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>المنتج/البوكس</th>
                                                    <th>الكمية</th>
                                                    <th>الوحدة</th>
                                                    <th>السعر</th>
                                                    <th>المجموع</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($order->orderItems as $item)
                                                    <tr>
                                                        <td>
                                                            @if ($item->type === 'product')
                                                                {{ $item->product->name_ar ?? 'منتج غير محدد' }}
                                                            @else
                                                                {{ $item->box->name_ar ?? 'بوكس غير محدد' }} -
                                                                {{ $item->size_name ?? 'حجم غير محدد' }}
                                                            @endif
                                                        </td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>{{ $item->unit ?? 'وحدة' }}</td>
                                                        <td>{{ number_format($item->unit_price ?? 0, 2) }} ج.م</td>
                                                        <td>{{ number_format($item->total_price ?? 0, 2) }} ج.م</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Summary -->
                            <div class="row mt-4">
                                <div class="col-md-6 offset-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>المجموع الفرعي:</strong></td>
                                            <td>{{ number_format($order->subtotal ?? 0, 2) }} ج.م</td>
                                        </tr>
                                        <tr>
                                            <td><strong>رسوم التوصيل:</strong></td>
                                            <td>{{ number_format($order->delivery_fee ?? 0, 2) }} ج.م</td>
                                        </tr>
                                        @if (($order->discount_amount ?? 0) > 0)
                                            <tr>
                                                <td><strong>الخصم:</strong></td>
                                                <td>-{{ number_format($order->discount_amount, 2) }} ج.م</td>
                                            </tr>
                                        @endif
                                        <tr class="border-top">
                                            <td><strong>المجموع الكلي:</strong></td>
                                            <td><strong>{{ number_format($order->total_amount ?? 0, 2) }} ج.م</strong></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Notes -->
                            @if ($order->notes && !empty($order->notes))
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <h4>ملاحظات</h4>
                                        <p>{{ $order->notes }}</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Footer -->
                            <div class="row mt-5">
                                <div class="col-12 text-center">
                                    <p class="text-muted">
                                        تم طباعة هذا الطلب في {{ now()->format('Y-m-d H:i') }}<br>
                                        شكراً لاختياركم خدماتنا
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Styles -->
    <style>
        @media print {

            .btn,
            .page-header,
            .card-header {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            body {
                font-size: 12px;
            }

            .table {
                font-size: 11px;
            }

            .badge {
                border: 1px solid #000;
                background: none !important;
                color: #000 !important;
            }
        }
    </style>
@endsection
