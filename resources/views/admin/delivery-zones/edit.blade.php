@extends('admin.layouts.main')

@section('title', 'تعديل منطقة التوصيل - ' . $deliveryZone->name_ar)

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">تعديل منطقة التوصيل - {{ $deliveryZone->name_ar }}</h5>
                                <p class="text-muted mb-0">تعديل معلومات منطقة التوصيل</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.delivery-zones.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-right"></i> العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">معلومات منطقة التوصيل</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.delivery-zones.update', $deliveryZone) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <!-- الاسم بالعربية -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name_ar">الاسم بالعربية <span class="text-danger">*</span></label>
                                            <input type="text" name="name_ar" id="name_ar"
                                                class="form-control @error('name_ar') is-invalid @enderror"
                                                value="{{ old('name_ar', $deliveryZone->name_ar) }}" required>
                                            @error('name_ar')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- الاسم بالإنجليزية -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name_en">الاسم بالإنجليزية <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="name_en" id="name_en"
                                                class="form-control @error('name_en') is-invalid @enderror"
                                                value="{{ old('name_en', $deliveryZone->name_en) }}" required>
                                            @error('name_en')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- رسوم التوصيل -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_fee">رسوم التوصيل (ج.م) <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" name="delivery_fee" id="delivery_fee"
                                                class="form-control @error('delivery_fee') is-invalid @enderror"
                                                value="{{ old('delivery_fee', $deliveryZone->delivery_fee) }}"
                                                min="0" step="0.01" required>
                                            @error('delivery_fee')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- الحد الأدنى للطلب -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="min_order_amount">الحد الأدنى للطلب (ج.م)</label>
                                            <input type="number" name="min_order_amount" id="min_order_amount"
                                                class="form-control @error('min_order_amount') is-invalid @enderror"
                                                value="{{ old('min_order_amount', $deliveryZone->min_order_amount) }}"
                                                min="0" step="0.01">
                                            <small class="form-text text-muted">إذا تم تحديد قيمة، سيتم التوصيل مجاناً
                                                للطلبات التي تتجاوز هذا المبلغ</small>
                                            @error('min_order_amount')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- وقت التوصيل المتوقع -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_time_minutes">وقت التوصيل المتوقع (دقائق)</label>
                                            <input type="number" name="delivery_time_minutes" id="delivery_time_minutes"
                                                class="form-control @error('delivery_time_minutes') is-invalid @enderror"
                                                value="{{ old('delivery_time_minutes', $deliveryZone->delivery_time_minutes) }}"
                                                min="1">
                                            @error('delivery_time_minutes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- نوع التوصيل -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_type">نوع التوصيل</label>
                                            <select name="delivery_type" id="delivery_type"
                                                class="form-control @error('delivery_type') is-invalid @enderror">
                                                <option value="instant"
                                                    {{ old('delivery_type', $deliveryZone->delivery_type ?? 'instant') == 'instant' ? 'selected' : '' }}>
                                                    توصيل فوري</option>
                                                <option value="scheduled"
                                                    {{ old('delivery_type', $deliveryZone->delivery_type ?? 'instant') == 'scheduled' ? 'selected' : '' }}>
                                                    توصيل مجدول</option>
                                            </select>
                                            @error('delivery_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- الحالة -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="is_active">الحالة</label>
                                            <select name="is_active" id="is_active"
                                                class="form-control @error('is_active') is-invalid @enderror">
                                                <option value="1"
                                                    {{ old('is_active', $deliveryZone->is_active) == '1' ? 'selected' : '' }}>
                                                    نشط</option>
                                                <option value="0"
                                                    {{ old('is_active', $deliveryZone->is_active) == '0' ? 'selected' : '' }}>
                                                    غير نشط</option>
                                            </select>
                                            @error('is_active')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- الوصف بالعربية -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="description_ar">الوصف بالعربية</label>
                                            <textarea name="description_ar" id="description_ar" rows="3"
                                                class="form-control @error('description_ar') is-invalid @enderror">{{ old('description_ar', $deliveryZone->description_ar) }}</textarea>
                                            @error('description_ar')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- الوصف بالإنجليزية -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="description_en">الوصف بالإنجليزية</label>
                                            <textarea name="description_en" id="description_en" rows="3"
                                                class="form-control @error('description_en') is-invalid @enderror">{{ old('description_en', $deliveryZone->description_en) }}</textarea>
                                            @error('description_en')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- أزرار الإجراءات -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group text-end">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ti ti-check"></i> حفظ التغييرات
                                            </button>
                                            <a href="{{ route('admin.delivery-zones.index') }}"
                                                class="btn btn-secondary">
                                                <i class="ti ti-x"></i> إلغاء
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // تحديث رسوم التوصيل عند تغيير الحد الأدنى للطلب
            $('#min_order_amount').on('input', function() {
                const minAmount = parseFloat($(this).val()) || 0;
                if (minAmount > 0) {
                    $('#delivery_fee').attr('placeholder', 'سيتم التوصيل مجاناً للطلبات فوق ' + minAmount +
                        ' ج.م');
                } else {
                    $('#delivery_fee').attr('placeholder', 'رسوم التوصيل');
                }
            });

            // التحقق من صحة البيانات قبل الإرسال
            $('form').on('submit', function(e) {
                const deliveryFee = parseFloat($('#delivery_fee').val()) || 0;
                const minOrderAmount = parseFloat($('#min_order_amount').val()) || 0;

                if (deliveryFee < 0) {
                    e.preventDefault();
                    alert('رسوم التوصيل لا يمكن أن تكون سالبة');
                    $('#delivery_fee').focus();
                    return false;
                }

                if (minOrderAmount < 0) {
                    e.preventDefault();
                    alert('الحد الأدنى للطلب لا يمكن أن يكون سالباً');
                    $('#min_order_amount').focus();
                    return false;
                }
            });
        });
    </script>
@endpush
