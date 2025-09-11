@extends('admin.layouts.main')

@section('title', 'تفاصيل منطقة التوصيل - ' . $deliveryZone->name_ar)

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">تفاصيل منطقة التوصيل - {{ $deliveryZone->name_ar }}</h5>
                                <p class="text-muted mb-0">عرض تفاصيل منطقة التوصيل</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.delivery-zones.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-right"></i> العودة للقائمة
                            </a>
                            <a href="{{ route('admin.delivery-zones.edit', $deliveryZone) }}" class="btn btn-warning">
                                <i class="ti ti-edit"></i> تعديل
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">معلومات منطقة التوصيل</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- المعلومات الأساسية -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">المعلومات الأساسية</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>الاسم بالعربية:</strong></td>
                                                    <td>{{ $deliveryZone->name_ar }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>الاسم بالإنجليزية:</strong></td>
                                                    <td>{{ $deliveryZone->name_en }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>نوع التوصيل:</strong></td>
                                                    <td>
                                                        @if ($deliveryZone->delivery_type == 'instant')
                                                            <span class="badge badge-info">توصيل فوري</span>
                                                        @else
                                                            <span class="badge badge-warning">توصيل مجدول</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>الحالة:</strong></td>
                                                    <td>
                                                        @if ($deliveryZone->is_active)
                                                            <span class="badge badge-success">نشط</span>
                                                        @else
                                                            <span class="badge badge-danger">غير نشط</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>تاريخ الإنشاء:</strong></td>
                                                    <td>{{ $deliveryZone->created_at->format('Y-m-d H:i') }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>آخر تحديث:</strong></td>
                                                    <td>{{ $deliveryZone->updated_at->format('Y-m-d H:i') }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- معلومات التوصيل -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">معلومات التوصيل</h6>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <td><strong>رسوم التوصيل:</strong></td>
                                                    <td>{{ number_format($deliveryZone->delivery_fee, 2) }} ج.م</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>الحد الأدنى للطلب:</strong></td>
                                                    <td>
                                                        @if ($deliveryZone->min_order_amount)
                                                            {{ number_format($deliveryZone->min_order_amount, 2) }} ج.م
                                                        @else
                                                            <span class="text-muted">غير محدد</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>وقت التوصيل المتوقع:</strong></td>
                                                    <td>
                                                        @if ($deliveryZone->delivery_time_minutes)
                                                            {{ $deliveryZone->delivery_time_minutes }} دقيقة
                                                        @else
                                                            <span class="text-muted">غير محدد</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>التوصيل المجاني:</strong></td>
                                                    <td>
                                                        @if ($deliveryZone->min_order_amount)
                                                            <span class="badge badge-info">متاح للطلبات فوق
                                                                {{ number_format($deliveryZone->min_order_amount, 2) }}
                                                                ج.م</span>
                                                        @else
                                                            <span class="badge badge-secondary">غير متاح</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- الوصف -->
                            @if ($deliveryZone->description_ar || $deliveryZone->description_en)
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">الوصف</h6>
                                            </div>
                                            <div class="card-body">
                                                @if ($deliveryZone->description_ar)
                                                    <div class="mb-3">
                                                        <strong>الوصف بالعربية:</strong>
                                                        <p class="mt-2">{{ $deliveryZone->description_ar }}</p>
                                                    </div>
                                                @endif

                                                @if ($deliveryZone->description_en)
                                                    <div>
                                                        <strong>الوصف بالإنجليزية:</strong>
                                                        <p class="mt-2">{{ $deliveryZone->description_en }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- إحصائيات الطلبات -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">إحصائيات الطلبات</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="text-center">
                                                        <div class="h4 text-primary">{{ $deliveryZone->orders_count ?? 0 }}
                                                        </div>
                                                        <div class="text-muted">إجمالي الطلبات</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="text-center">
                                                        <div class="h4 text-success">
                                                            {{ number_format($deliveryZone->total_revenue ?? 0, 2) }} ج.م
                                                        </div>
                                                        <div class="text-muted">إجمالي الإيرادات</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="text-center">
                                                        <div class="h4 text-info">
                                                            {{ number_format($deliveryZone->avg_order_value ?? 0, 2) }} ج.م
                                                        </div>
                                                        <div class="text-muted">متوسط قيمة الطلب</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="text-center">
                                                        <div class="h4 text-warning">
                                                            {{ $deliveryZone->free_delivery_orders_count ?? 0 }}</div>
                                                        <div class="text-muted">طلبات التوصيل المجاني</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
