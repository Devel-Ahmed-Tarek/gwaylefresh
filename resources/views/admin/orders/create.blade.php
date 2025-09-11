@extends('admin.layouts.main')

@section('title', 'إنشاء طلب جديد')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">إنشاء طلب جديد</h5>
                                <p class="text-muted mb-0">إضافة طلب جديد للعميل</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-right"></i> العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Form Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">معلومات الطلب</h5>
                        </div>
                        <div class="card-body">

                            <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
                                @csrf
                                <div class="row">
                                    <!-- معلومات العميل -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="user_id">العميل</label>
                                            <select name="user_id" id="user_id"
                                                class="form-control @error('user_id') is-invalid @enderror" required>
                                                <option value="">اختر العميل</option>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}"
                                                        {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }} - {{ $user->phone ?? $user->email }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('user_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="customer_name">اسم العميل</label>
                                            <input type="text" name="customer_name" id="customer_name"
                                                class="form-control @error('customer_name') is-invalid @enderror"
                                                value="{{ old('customer_name') }}" required>
                                            @error('customer_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="customer_phone">رقم الهاتف</label>
                                            <input type="text" name="customer_phone" id="customer_phone"
                                                class="form-control @error('customer_phone') is-invalid @enderror"
                                                value="{{ old('customer_phone') }}" required>
                                            @error('customer_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- معلومات التوصيل -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="order_type">نوع الطلب</label>
                                            <select name="order_type" id="order_type"
                                                class="form-control @error('order_type') is-invalid @enderror" required>
                                                <option value="individual"
                                                    {{ old('order_type') == 'individual' ? 'selected' : '' }}>
                                                    منتجات فردية
                                                </option>
                                                <option value="box" {{ old('order_type') == 'box' ? 'selected' : '' }}>
                                                    بوكس
                                                </option>
                                                <option value="subscription"
                                                    {{ old('order_type') == 'subscription' ? 'selected' : '' }}>اشتراك
                                                </option>
                                            </select>
                                            @error('order_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="delivery_type">نوع التوصيل</label>
                                            <select name="delivery_type" id="delivery_type"
                                                class="form-control @error('delivery_type') is-invalid @enderror" required>
                                                <option value="instant"
                                                    {{ old('delivery_type') == 'instant' ? 'selected' : '' }}>توصيل
                                                    فوري
                                                </option>
                                                <option value="scheduled"
                                                    {{ old('delivery_type') == 'scheduled' ? 'selected' : '' }}>
                                                    توصيل مجدول
                                                </option>
                                            </select>
                                            @error('delivery_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="delivery_zone_id">منطقة التوصيل</label>
                                            <select name="delivery_zone_id" id="delivery_zone_id"
                                                class="form-control @error('delivery_zone_id') is-invalid @enderror">
                                                <option value="">اختر منطقة التوصيل</option>
                                                @foreach ($deliveryZones as $zone)
                                                    <option value="{{ $zone->id }}"
                                                        {{ old('delivery_zone_id') == $zone->id ? 'selected' : '' }}>
                                                        {{ $zone->name_ar }} - {{ $zone->delivery_fee }} ج.م
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('delivery_zone_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group" id="delivery_date_group" style="display: none;">
                                            <label for="delivery_date">تاريخ التوصيل</label>
                                            <input type="date" name="delivery_date" id="delivery_date"
                                                class="form-control @error('delivery_date') is-invalid @enderror"
                                                value="{{ old('delivery_date') }}">
                                            @error('delivery_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="form-group" id="delivery_time_group" style="display: none;">
                                            <label for="delivery_time">وقت التوصيل</label>
                                            <input type="time" name="delivery_time" id="delivery_time"
                                                class="form-control @error('delivery_time') is-invalid @enderror"
                                                value="{{ old('delivery_time') }}">
                                            @error('delivery_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- عنوان التوصيل -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="delivery_address">عنوان التوصيل</label>
                                            <textarea name="delivery_address" id="delivery_address" rows="3"
                                                class="form-control @error('delivery_address') is-invalid @enderror" required>{{ old('delivery_address') }}</textarea>
                                            @error('delivery_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- إضافة المنتجات -->
                                <div class="row">
                                    <div class="col-12">
                                        <h4>إضافة المنتجات والبوكسات</h4>
                                        <p class="text-muted mb-3">اختر نوع العنصر أولاً، ثم اختر المنتج أو البوكس، وأدخل
                                            الكمية</p>
                                        <div id="items-container">
                                            <div class="item-row row mb-3">
                                                <div class="col-md-3">
                                                    <select name="items[0][type]" class="form-control item-type" required>
                                                        <option value="">اختر النوع</option>
                                                        <option value="product">منتج</option>
                                                        <option value="box">بوكس</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <select name="items[0][product_id]"
                                                        class="form-control product-select" style="display: none;">
                                                        <option value="">اختر المنتج</option>
                                                        @foreach ($products as $product)
                                                            <option value="{{ $product->id }}"
                                                                data-price="{{ $product->current_price }}">
                                                                {{ $product->name_ar }} - {{ $product->current_price }}
                                                                ج.م
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <select name="items[0][box_id]" class="form-control box-select"
                                                        style="display: none;">
                                                        <option value="">اختر البوكس</option>
                                                        @foreach ($boxes as $box)
                                                            <option value="{{ $box->id }}">
                                                                {{ $box->name_ar }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <select name="items[0][size_code]" class="form-control size-select"
                                                        style="display: none;">
                                                        <option value="">اختر الحجم</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="number" name="items[0][quantity]"
                                                        class="form-control quantity-input" placeholder="الكمية"
                                                        min="0.01" step="0.01" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger remove-item"
                                                        style="display: none;">حذف</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="btn-group mt-3">
                                            <button type="button" class="btn btn-success" id="add-product">
                                                <i class="ti ti-plus"></i> إضافة منتج
                                            </button>
                                            <button type="button" class="btn btn-info" id="add-box">
                                                <i class="ti ti-plus"></i> إضافة بوكس
                                            </button>
                                        </div>
                                        <div class="alert alert-info mt-3">
                                            <i class="ti ti-info-circle"></i>
                                            <strong>ملاحظة:</strong> يمكنك إضافة أكثر من منتج أو بوكس في نفس الطلب. اضغط على
                                            "حذف" لإزالة أي عنصر.
                                        </div>
                                    </div>
                                </div>

                                <!-- ملاحظات -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="notes">ملاحظات</label>
                                            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                                            @error('notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- ملخص الطلب -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>ملخص الطلب</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><strong>المجموع الفرعي:</strong> <span
                                                                id="subtotal">0.00</span>
                                                            ج.م</p>
                                                        <p><strong>رسوم التوصيل:</strong> <span
                                                                id="delivery_fee">0.00</span>
                                                            ج.م</p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>الخصم:</strong> <span id="discount_amount">0.00</span>
                                                            ج.م
                                                        </p>
                                                        <p><strong>المجموع الإجمالي:</strong> <span
                                                                id="total_amount">0.00</span> ج.م
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> إنشاء الطلب
                            </button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> إلغاء
                            </a>
                        </div>
                        </form>
                    </div>
                </div>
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
            let itemIndex = 1;

            // إظهار/إخفاء حقول التوصيل المجدول
            $('#delivery_type').change(function() {
                if ($(this).val() === 'scheduled') {
                    $('#delivery_date_group, #delivery_time_group').show();
                } else {
                    $('#delivery_date_group, #delivery_time_group').hide();
                }
            });

            // تغيير نوع العنصر
            $(document).on('change', '.item-type', function() {
                const type = $(this).val();
                const row = $(this).closest('.item-row');

                if (type === 'product') {
                    row.find('.product-select').show();
                    row.find('.box-select').hide();
                    row.find('.size-select').hide();
                } else if (type === 'box') {
                    row.find('.product-select').hide();
                    row.find('.box-select').show();
                    row.find('.size-select').show();
                } else {
                    row.find('.product-select, .box-select, .size-select').hide();
                }
            });

            // تغيير البوكس
            $(document).on('change', '.box-select', function() {
                const boxId = $(this).val();
                const sizeSelect = $(this).closest('.item-row').find('.size-select');

                if (boxId) {
                    $.get(`/admin/api/boxes/${boxId}`, function(data) {
                        sizeSelect.empty().append('<option value="">اختر الحجم</option>');
                        data.sizes.forEach(function(size) {
                            sizeSelect.append(
                                `<option value="${size.size_code}" data-price="${size.current_price}">${size.size_name} - ${size.current_price} ج.م</option>`
                            );
                        });
                    });
                } else {
                    sizeSelect.empty().append('<option value="">اختر الحجم</option>');
                }
            });

            // إضافة منتج جديد
            $('#add-product').click(function() {
                const newRow = $('.item-row').first().clone();
                newRow.find('select, input').val('');
                newRow.find('.item-type').val('product');
                newRow.find('.product-select').show();
                newRow.find('.box-select, .size-select').hide();
                newRow.find('select, input').attr('name', function(i, name) {
                    return name.replace(/\[0\]/, `[${itemIndex}]`);
                });
                newRow.find('.remove-item').show();
                newRow.appendTo('#items-container');
                itemIndex++;
            });

            // إضافة بوكس جديد
            $('#add-box').click(function() {
                const newRow = $('.item-row').first().clone();
                newRow.find('select, input').val('');
                newRow.find('.item-type').val('box');
                newRow.find('.box-select').show();
                newRow.find('.product-select').hide();
                newRow.find('.size-select').show();
                newRow.find('select, input').attr('name', function(i, name) {
                    return name.replace(/\[0\]/, `[${itemIndex}]`);
                });
                newRow.find('.remove-item').show();
                newRow.appendTo('#items-container');
                itemIndex++;
            });

            // حذف عنصر
            $(document).on('click', '.remove-item', function() {
                if ($('.item-row').length > 1) {
                    $(this).closest('.item-row').remove();
                    calculateTotals();
                }
            });

            // إظهار زر الحذف عند إضافة عنصر جديد
            $(document).on('change', '.item-type', function() {
                const row = $(this).closest('.item-row');
                if ($(this).val() !== '') {
                    row.find('.remove-item').show();
                }
            });

            // حساب المجاميع
            function calculateTotals() {
                const items = [];

                $('.item-row').each(function() {
                    const type = $(this).find('.item-type').val();
                    const quantity = parseFloat($(this).find('.quantity-input').val()) || 0;

                    if (type === 'product') {
                        const productId = $(this).find('.product-select').val();
                        if (productId && quantity > 0) {
                            items.push({
                                type: 'product',
                                product_id: productId,
                                quantity: quantity
                            });
                        }
                    } else if (type === 'box') {
                        const boxId = $(this).find('.box-select').val();
                        const sizeCode = $(this).find('.size-select').val();
                        if (boxId && sizeCode && quantity > 0) {
                            items.push({
                                type: 'box',
                                box_id: boxId,
                                size_code: sizeCode,
                                quantity: quantity
                            });
                        }
                    }
                });

                if (items.length > 0) {
                    $.post('/admin/api/calculate-totals', {
                        items: items,
                        delivery_zone_id: $('#delivery_zone_id').val(),
                        _token: $('meta[name="csrf-token"]').attr('content')
                    }, function(data) {
                        $('#subtotal').text(data.subtotal);
                        $('#delivery_fee').text(data.delivery_fee);
                        $('#discount_amount').text(data.discount_amount);
                        $('#total_amount').text(data.total_amount);
                    });
                } else {
                    $('#subtotal, #delivery_fee, #discount_amount, #total_amount').text('0.00');
                }
            }

            // تحديث المجاميع عند تغيير أي قيمة
            $(document).on('change',
                '.item-type, .product-select, .box-select, .size-select, .quantity-input, #delivery_zone_id',
                calculateTotals);
            $(document).on('input', '.quantity-input', calculateTotals);

            // تحديث نوع التوصيل عند التحميل
            $('#delivery_type').trigger('change');
        });
    </script>
@endpush
