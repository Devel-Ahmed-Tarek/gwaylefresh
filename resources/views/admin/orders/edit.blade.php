@extends('admin.layouts.main')

@section('title', 'تعديل الطلب - ' . $order->order_number)

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">تعديل الطلب - {{ $order->order_number }}</h5>
                                <p class="text-muted mb-0">تعديل تفاصيل الطلب</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-right"></i> العودة للتفاصيل
                            </a>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-info">
                                <i class="ti ti-list"></i> قائمة الطلبات
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="row">
                <div class="col-12">
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                        @csrf
                        @method('PUT')

                        <!-- Order Status -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="ti ti-settings"></i> حالة الطلب
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status" class="form-label">الحالة</label>
                                            <select name="status" id="status" class="form-control" required>
                                                <option value="pending"
                                                    {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>معلق
                                                </option>
                                                <option value="confirmed"
                                                    {{ old('status', $order->status) == 'confirmed' ? 'selected' : '' }}>
                                                    مؤكد</option>
                                                <option value="preparing"
                                                    {{ old('status', $order->status) == 'preparing' ? 'selected' : '' }}>قيد
                                                    التحضير</option>
                                                <option value="ready"
                                                    {{ old('status', $order->status) == 'ready' ? 'selected' : '' }}>جاهز
                                                </option>
                                                <option value="delivered"
                                                    {{ old('status', $order->status) == 'delivered' ? 'selected' : '' }}>تم
                                                    التسليم</option>
                                                <option value="cancelled"
                                                    {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>
                                                    ملغي</option>
                                            </select>
                                            @error('status')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payment_status" class="form-label">حالة الدفع</label>
                                            <select name="payment_status" id="payment_status" class="form-control" required>
                                                <option value="pending"
                                                    {{ old('payment_status', $order->payment_status) == 'pending' ? 'selected' : '' }}>
                                                    معلق</option>
                                                <option value="paid"
                                                    {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>
                                                    مدفوع</option>
                                                <option value="failed"
                                                    {{ old('payment_status', $order->payment_status) == 'failed' ? 'selected' : '' }}>
                                                    فشل</option>
                                                <option value="refunded"
                                                    {{ old('payment_status', $order->payment_status) == 'refunded' ? 'selected' : '' }}>
                                                    مسترد</option>
                                            </select>
                                            @error('payment_status')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Information -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="ti ti-truck"></i> معلومات التوصيل
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_date" class="form-label">تاريخ التوصيل</label>
                                            <input type="date" name="delivery_date" id="delivery_date"
                                                class="form-control"
                                                value="{{ old('delivery_date', $order->delivery_date ? $order->delivery_date->format('Y-m-d') : '') }}">
                                            @error('delivery_date')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_time" class="form-label">وقت التوصيل</label>
                                            <input type="time" name="delivery_time" id="delivery_time"
                                                class="form-control"
                                                value="{{ old('delivery_time', $order->delivery_time) }}">
                                            @error('delivery_time')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Information -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="ti ti-user"></i> معلومات العميل
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="customer_name" class="form-label">اسم العميل</label>
                                            <input type="text" name="customer_name" id="customer_name"
                                                class="form-control"
                                                value="{{ old('customer_name', $order->customer_name) }}" required>
                                            @error('customer_name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="customer_phone" class="form-label">رقم الهاتف</label>
                                            <input type="text" name="customer_phone" id="customer_phone"
                                                class="form-control"
                                                value="{{ old('customer_phone', $order->customer_phone) }}" required>
                                            @error('customer_phone')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="delivery_address" class="form-label">عنوان التوصيل</label>
                                    <textarea name="delivery_address" id="delivery_address" rows="3" class="form-control">{{ old('delivery_address', is_array($order->delivery_address) ? json_encode($order->delivery_address, JSON_UNESCAPED_UNICODE) : $order->delivery_address) }}</textarea>
                                    @error('delivery_address')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="notes" class="form-label">ملاحظات</label>
                                    <textarea name="notes" id="notes" rows="3" class="form-control">{{ old('notes', $order->notes) }}</textarea>
                                    @error('notes')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="ti ti-shopping-cart"></i> عناصر الطلب
                                </h5>
                            </div>
                            <div class="card-body">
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
                                                        <div class="font-weight-bold">
                                                            {{ is_array($item->item_name) ? json_encode($item->item_name, JSON_UNESCAPED_UNICODE) : $item->item_name ?? 'عنصر غير محدد' }}
                                                        </div>
                                                        <div class="text-muted">{{ $item->unit ?? 'وحدة' }}</div>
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
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="ti ti-calculator"></i> ملخص الطلب
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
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
                                                <td><strong>الإجمالي:</strong></td>
                                                <td><strong>{{ number_format($order->total_amount ?? 0, 2) }} ج.م</strong>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <div class="text-end">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary me-2">
                                        <i class="ti ti-x"></i> إلغاء
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-check"></i> حفظ التغييرات
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
