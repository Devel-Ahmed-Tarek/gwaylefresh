@extends('admin.layouts.main')

@section('title', 'إضافة طلب سريع')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">الرئيسية</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">الطلبات</a></li>
                                <li class="breadcrumb-item" aria-current="page">إضافة طلب سريع</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">إضافة طلب سريع</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="ti ti-shopping-cart-plus"></i>
                                إضافة طلب جديد
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- معلومات العميل -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="text-primary mb-3">
                                        <i class="ti ti-user"></i>
                                        معلومات العميل
                                    </h5>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="customer_search">البحث عن العميل</label>
                                        <div class="input-group">
                                            <input type="text" id="customer_search" class="form-control"
                                                placeholder="ابحث بالاسم أو البريد الإلكتروني">
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-primary" type="button" id="search_customer">
                                                    <i class="ti ti-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div id="customer_results" class="mt-2" style="display: none;">
                                            <!-- نتائج البحث ستظهر هنا -->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="selected_customer">العميل المحدد</label>
                                        <input type="text" id="selected_customer" class="form-control" readonly
                                            placeholder="لم يتم اختيار عميل">
                                        <input type="hidden" id="customer_id" name="customer_id">
                                    </div>
                                </div>
                            </div>

                            <!-- إضافة المنتجات والبوكسات -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="text-primary mb-3">
                                        <i class="ti ti-package"></i>
                                        المنتجات والبوكسات
                                    </h5>
                                </div>
                                <div class="col-12">
                                    <div class="btn-group mb-3">
                                        <button type="button" class="btn btn-success" id="add_products_btn">
                                            <i class="ti ti-plus"></i>
                                            إضافة منتجات
                                        </button>
                                        <button type="button" class="btn btn-info" id="add_boxes_btn">
                                            <i class="ti ti-plus"></i>
                                            إضافة بوكسات
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- عربة التسوق -->
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="text-primary mb-3">
                                        <i class="ti ti-shopping-cart"></i>
                                        عربة التسوق
                                    </h5>
                                    <div id="cart_items" class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>النوع</th>
                                                    <th>الاسم</th>
                                                    <th>الحجم</th>
                                                    <th>الكمية</th>
                                                    <th>السعر</th>
                                                    <th>المجموع</th>
                                                    <th>الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody id="cart_tbody">
                                                <tr id="empty_cart">
                                                    <td colspan="7" class="text-center text-muted">
                                                        <i class="ti ti-shopping-cart-off"></i>
                                                        عربة التسوق فارغة
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- ملخص الطلب -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="delivery_zone">منطقة التوصيل</label>
                                        <select name="delivery_zone_id" id="delivery_zone" class="form-control">
                                            <option value="">اختر منطقة التوصيل</option>
                                            @foreach ($deliveryZones as $zone)
                                                <option value="{{ $zone->id }}" data-fee="{{ $zone->delivery_fee }}"
                                                    data-min-amount="{{ $zone->min_order_amount }}">
                                                    {{ $zone->name_ar }} - {{ $zone->delivery_fee }} ج.م
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="order_type">نوع الطلب</label>
                                        <select name="order_type" id="order_type" class="form-control">
                                            <option value="delivery">توصيل</option>
                                            <option value="pickup">استلام</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="delivery_type">نوع التوصيل</label>
                                        <select name="delivery_type" id="delivery_type" class="form-control">
                                            <option value="instant">توصيل فوري</option>
                                            <option value="scheduled">توصيل مجدول</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- ملخص المبالغ -->
                            <div class="row mt-4">
                                <div class="col-md-8">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title">ملخص الطلب</h6>
                                            <div class="row">
                                                <div class="col-6">
                                                    <p class="mb-1">إجمالي المنتجات:</p>
                                                    <p class="mb-1">رسوم التوصيل:</p>
                                                    <p class="mb-1"><strong>المجموع الكلي:</strong></p>
                                                </div>
                                                <div class="col-6 text-right">
                                                    <p class="mb-1" id="subtotal">0.00 ج.م</p>
                                                    <p class="mb-1" id="delivery_fee">0.00 ج.م</p>
                                                    <p class="mb-1"><strong id="total">0.00 ج.م</strong></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-primary btn-lg" id="create_order_btn">
                                            <i class="ti ti-check"></i>
                                            إنشاء الطلب
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                            <i class="ti ti-arrow-left"></i>
                                            إلغاء
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal لإضافة المنتجات -->
    <div class="modal fade" id="productsModal" tabindex="-1" aria-labelledby="productsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productsModalLabel">
                        <i class="ti ti-package"></i>
                        اختيار المنتجات
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- البحث والتصفية -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" id="product_search" class="form-control"
                                placeholder="ابحث عن منتج...">
                        </div>
                        <div class="col-md-3">
                            <select id="category_filter" class="form-control">
                                <option value="">جميع الفئات</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-primary w-100" id="search_products">
                                <i class="ti ti-search"></i>
                                بحث
                            </button>
                        </div>
                    </div>

                    <!-- قائمة المنتجات -->
                    <div class="row" id="products_list">
                        @foreach ($products as $product)
                            <div class="col-md-4 mb-3 product-item" data-product-id="{{ $product->id }}"
                                data-category-id="{{ $product->category_id }}">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $product->name_ar }}</h6>
                                        <p class="card-text text-muted small">{{ $product->description_ar }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-primary font-weight-bold">{{ $product->current_price }}
                                                ج.م</span>
                                            <button type="button" class="btn btn-sm btn-success add-product-btn"
                                                data-product-id="{{ $product->id }}">
                                                <i class="ti ti-plus"></i>
                                                إضافة
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal لإضافة البوكسات -->
    <div class="modal fade" id="boxesModal" tabindex="-1" aria-labelledby="boxesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="boxesModalLabel">
                        <i class="ti ti-package"></i>
                        اختيار البوكسات
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- البحث والتصفية -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="text" id="box_search" class="form-control" placeholder="ابحث عن بوكس...">
                        </div>
                        <div class="col-md-3">
                            <select id="box_category_filter" class="form-control">
                                <option value="">جميع الفئات</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-primary w-100" id="search_boxes">
                                <i class="ti ti-search"></i>
                                بحث
                            </button>
                        </div>
                    </div>

                    <!-- قائمة البوكسات -->
                    <div class="row" id="boxes_list">
                        @foreach ($boxes as $box)
                            <div class="col-md-4 mb-3 box-item" data-box-id="{{ $box->id }}">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $box->name_ar }}</h6>
                                        <p class="card-text text-muted small">{{ $box->description_ar }}</p>
                                        <div class="mb-2">
                                            <small class="text-muted">الأحجام المتاحة:</small>
                                            <div class="mt-1">
                                                @foreach ($box->boxSizes as $size)
                                                    <span class="badge badge-secondary me-1">{{ $size->size_name }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-info add-box-btn"
                                            data-box-id="{{ $box->id }}">
                                            <i class="ti ti-plus"></i>
                                            إضافة
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal لاختيار حجم البوكس -->
    <div class="modal fade" id="boxSizeModal" tabindex="-1" aria-labelledby="boxSizeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="boxSizeModalLabel">اختيار حجم البوكس</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="box_size_select">اختر الحجم:</label>
                        <select id="box_size_select" class="form-control">
                            <option value="">اختر الحجم</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="box_quantity">الكمية:</label>
                        <input type="number" id="box_quantity" class="form-control" value="1" min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="confirm_box_add">إضافة</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal لاختيار كمية المنتج -->
    <div class="modal fade" id="productQuantityModal" tabindex="-1" aria-labelledby="productQuantityModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productQuantityModalLabel">اختيار كمية المنتج</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="product_quantity">الكمية:</label>
                        <input type="number" id="product_quantity" class="form-control" value="1" min="0.01"
                            step="0.01">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="confirm_product_add">إضافة</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let cart = [];
            let currentProductId = null;
            let currentBoxId = null;

            // البحث عن العملاء
            $('#search_customer').click(function() {
                const searchTerm = $('#customer_search').val();
                if (searchTerm.length < 2) {
                    alert('يرجى إدخال حرفين على الأقل للبحث');
                    return;
                }

                $.ajax({
                    url: '{{ route('admin.api.customers.search') }}',
                    method: 'GET',
                    data: {
                        search: searchTerm
                    },
                    success: function(response) {
                        displayCustomerResults(response.customers);
                    },
                    error: function(xhr) {
                        console.error('Search error:', xhr);
                        alert('حدث خطأ في البحث: ' + (xhr.responseJSON?.message ||
                            'خطأ غير معروف'));
                    }
                });
            });

            function displayCustomerResults(customers) {
                const resultsDiv = $('#customer_results');
                resultsDiv.empty();

                if (customers.length === 0) {
                    resultsDiv.html('<div class="alert alert-info">لم يتم العثور على عملاء</div>');
                } else {
                    customers.forEach(function(customer) {
                        const customerDiv = $(`
                    <div class="card mb-2 customer-item" data-customer-id="${customer.id}">
                        <div class="card-body p-2">
                            <h6 class="mb-1">${customer.name}</h6>
                            <small class="text-muted">${customer.email}</small>
                        </div>
                    </div>
                `);
                        resultsDiv.append(customerDiv);
                    });
                }

                resultsDiv.show();
            }

            // اختيار عميل
            $(document).on('click', '.customer-item', function() {
                const customerId = $(this).data('customer-id');
                const customerName = $(this).find('h6').text();

                $('#customer_id').val(customerId);
                $('#selected_customer').val(customerName);
                $('#customer_results').hide();
                $('#customer_search').val('');
            });

            // فتح modal المنتجات
            $('#add_products_btn').click(function() {
                $('#productsModal').modal('show');
            });

            // فتح modal البوكسات
            $('#add_boxes_btn').click(function() {
                $('#boxesModal').modal('show');
            });

            // البحث في المنتجات
            $('#search_products').click(function() {
                const searchTerm = $('#product_search').val();
                const categoryId = $('#category_filter').val();

                $('.product-item').each(function() {
                    const productName = $(this).find('.card-title').text().toLowerCase();
                    const productCategoryId = $(this).data('category-id');

                    let show = true;

                    if (searchTerm && !productName.includes(searchTerm.toLowerCase())) {
                        show = false;
                    }

                    if (categoryId && productCategoryId != categoryId) {
                        show = false;
                    }

                    $(this).toggle(show);
                });
            });

            // البحث في البوكسات
            $('#search_boxes').click(function() {
                const searchTerm = $('#box_search').val();

                $('.box-item').each(function() {
                    const boxName = $(this).find('.card-title').text().toLowerCase();

                    if (searchTerm && !boxName.includes(searchTerm.toLowerCase())) {
                        $(this).hide();
                    } else {
                        $(this).show();
                    }
                });
            });

            // إضافة منتج
            $(document).on('click', '.add-product-btn', function() {
                currentProductId = $(this).data('product-id');
                $('#productQuantityModal').modal('show');
            });

            // تأكيد إضافة منتج
            $('#confirm_product_add').click(function() {
                const quantity = parseFloat($('#product_quantity').val());

                if (quantity <= 0) {
                    alert('الكمية يجب أن تكون أكبر من صفر');
                    return;
                }

                // إضافة المنتج إلى العربة
                addProductToCart(currentProductId, quantity);
                $('#productQuantityModal').modal('hide');
                $('#product_quantity').val(1);
            });

            // إضافة بوكس
            $(document).on('click', '.add-box-btn', function() {
                currentBoxId = $(this).data('box-id');

                // جلب أحجام البوكس
                $.ajax({
                    url: '{{ route('admin.api.boxes.sizes') }}',
                    method: 'GET',
                    data: {
                        box_id: currentBoxId
                    },
                    success: function(response) {
                        const sizeSelect = $('#box_size_select');
                        sizeSelect.empty();
                        sizeSelect.append('<option value="">اختر الحجم</option>');

                        console.log('Box sizes response:', response.sizes);

                        response.sizes.forEach(function(size) {
                            console.log('Size:', size);
                            sizeSelect.append(
                                `<option value="${size.code}" data-price="${size.price}">${size.size_name} - ${size.price} ج.م</option>`
                            );
                        });

                        $('#boxSizeModal').modal('show');
                    },
                    error: function() {
                        alert('حدث خطأ في جلب أحجام البوكس');
                    }
                });
            });

            // تأكيد إضافة بوكس
            $('#confirm_box_add').click(function() {
                const sizeCode = $('#box_size_select').val();
                const quantity = parseInt($('#box_quantity').val());

                if (!sizeCode) {
                    alert('يرجى اختيار حجم البوكس');
                    return;
                }

                if (quantity <= 0) {
                    alert('الكمية يجب أن تكون أكبر من صفر');
                    return;
                }

                // إضافة البوكس إلى العربة
                addBoxToCart(currentBoxId, sizeCode, quantity);
                $('#boxSizeModal').modal('hide');
                $('#box_quantity').val(1);
            });

            function addProductToCart(productId, quantity) {
                // البحث عن المنتج في البيانات
                const productElement = $(`.product-item[data-product-id="${productId}"]`);
                const productName = productElement.find('.card-title').text();
                const productPrice = parseFloat(productElement.find('.text-primary').text().replace(' ج.م', ''));

                // التحقق من وجود المنتج في العربة
                const existingItem = cart.find(item => item.type === 'product' && item.id === productId);

                if (existingItem) {
                    existingItem.quantity += quantity;
                } else {
                    cart.push({
                        type: 'product',
                        id: productId,
                        name: productName,
                        price: productPrice,
                        quantity: quantity
                    });
                }

                updateCartDisplay();
            }

            function addBoxToCart(boxId, sizeCode, quantity) {
                console.log('addBoxToCart called with:', {
                    boxId,
                    sizeCode,
                    quantity
                });

                // البحث عن البوكس في البيانات
                const boxElement = $(`.box-item[data-box-id="${boxId}"]`);
                const boxName = boxElement.find('.card-title').text();
                const selectedSize = $(`#box_size_select option[value="${sizeCode}"]`);
                const sizeName = selectedSize.text().split(' - ')[0];
                const boxPrice = parseFloat(selectedSize.data('price'));

                console.log('Box details:', {
                    boxName,
                    sizeName,
                    boxPrice,
                    sizeCode
                });

                // التحقق من وجود البوكس في العربة
                const existingItem = cart.find(item => item.type === 'box' && item.id === boxId && item.sizeCode ===
                    sizeCode);

                if (existingItem) {
                    existingItem.quantity += quantity;
                } else {
                    cart.push({
                        type: 'box',
                        id: boxId,
                        name: boxName,
                        sizeCode: sizeCode,
                        sizeName: sizeName,
                        price: boxPrice,
                        quantity: quantity
                    });
                }

                updateCartDisplay();
            }

            function updateCartDisplay() {
                const tbody = $('#cart_tbody');
                tbody.empty();

                if (cart.length === 0) {
                    tbody.append(`
                <tr id="empty_cart">
                    <td colspan="7" class="text-center text-muted">
                        <i class="ti ti-shopping-cart-off"></i>
                        عربة التسوق فارغة
                    </td>
                </tr>
            `);
                } else {
                    cart.forEach(function(item, index) {
                        const total = item.price * item.quantity;
                        const row = $(`
                    <tr>
                        <td>
                            <span class="badge ${item.type === 'product' ? 'badge-success' : 'badge-info'}">
                                ${item.type === 'product' ? 'منتج' : 'بوكس'}
                            </span>
                        </td>
                        <td>${item.name}</td>
                        <td>${item.sizeName || '-'}</td>
                        <td>
                            <input type="number" class="form-control form-control-sm quantity-input"
                                   value="${item.quantity}" min="0.01" step="0.01"
                                   data-index="${index}">
                        </td>
                        <td>${item.price.toFixed(2)} ج.م</td>
                        <td>${total.toFixed(2)} ج.م</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger remove-item" data-index="${index}">
                                <i class="ti ti-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
                        tbody.append(row);
                    });
                }

                updateTotals();
            }

            // تحديث الكمية
            $(document).on('change', '.quantity-input', function() {
                const index = $(this).data('index');
                const newQuantity = parseFloat($(this).val());

                if (newQuantity <= 0) {
                    cart.splice(index, 1);
                } else {
                    cart[index].quantity = newQuantity;
                }

                updateCartDisplay();
            });

            // حذف عنصر
            $(document).on('click', '.remove-item', function() {
                const index = $(this).data('index');
                cart.splice(index, 1);
                updateCartDisplay();
            });

            function updateTotals() {
                let subtotal = 0;

                cart.forEach(function(item) {
                    subtotal += item.price * item.quantity;
                });

                const deliveryFee = parseFloat($('#delivery_zone option:selected').data('fee')) || 0;
                const total = subtotal + deliveryFee;

                $('#subtotal').text(subtotal.toFixed(2) + ' ج.م');
                $('#delivery_fee').text(deliveryFee.toFixed(2) + ' ج.م');
                $('#total').text(total.toFixed(2) + ' ج.م');
            }

            // تحديث الرسوم عند تغيير منطقة التوصيل
            $('#delivery_zone').change(function() {
                updateTotals();
            });

            // إنشاء الطلب
            $('#create_order_btn').click(function() {
                if (!$('#customer_id').val()) {
                    alert('يرجى اختيار عميل');
                    return;
                }

                if (cart.length === 0) {
                    alert('يرجى إضافة منتجات أو بوكسات للعربة');
                    return;
                }

                if (!$('#delivery_zone').val()) {
                    alert('يرجى اختيار منطقة التوصيل');
                    return;
                }

                // إرسال البيانات
                const orderData = {
                    customer_id: $('#customer_id').val(),
                    delivery_zone_id: $('#delivery_zone').val(),
                    order_type: $('#order_type').val(),
                    delivery_type: $('#delivery_type').val(),
                    items: cart.map(function(item) {
                        if (item.type === 'product') {
                            return {
                                type: 'product',
                                product_id: item.id,
                                quantity: item.quantity
                            };
                        } else {
                            return {
                                type: 'box',
                                box_id: item.id,
                                size_code: item.sizeCode,
                                quantity: item.quantity
                            };
                        }
                    })
                };

                // Debug: طباعة البيانات المرسلة
                console.log('Order Data:', orderData);
                console.log('Cart:', cart);

                $.ajax({
                    url: '{{ route('admin.orders.store') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ...orderData
                    },
                    success: function(response) {
                        alert('تم إنشاء الطلب بنجاح!');
                        window.location.href = '{{ route('admin.orders.index') }}';
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errorMessage = 'حدثت الأخطاء التالية:\n';
                            Object.values(xhr.responseJSON.errors).forEach(function(errors) {
                                errors.forEach(function(error) {
                                    errorMessage += '- ' + error + '\n';
                                });
                            });
                            alert(errorMessage);
                        } else {
                            alert('حدث خطأ في إنشاء الطلب');
                        }
                    }
                });
            });
        });
    </script>
@endsection
