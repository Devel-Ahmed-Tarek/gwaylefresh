@extends('admin.layouts.main')

@section('title', 'منتجات البوكس')
@section('page-title', 'منتجات البوكس')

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
                                <li class="breadcrumb-item"><a href="{{ route('admin.boxes.index') }}">البوكسات</a></li>
                                <li class="breadcrumb-item" aria-current="page">منتجات البوكس: {{ $box->name_ar }}</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">منتجات البوكس: {{ $box->name_ar }}</h2>
                                <p class="text-muted">إدارة المنتجات داخل البوكس</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Box Info Card -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-1">{{ $box->name_ar }}</h5>
                                    <p class="text-muted mb-0">{{ $box->name_en }} - {{ $box->size }} -
                                        {{ number_format($box->price, 2) }} ج.م</p>
                                </div>
                                <div class="col-md-4 text-end">
                                    <span class="badge {{ $box->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $box->is_active ? 'نشط' : 'غير نشط' }}
                                    </span>
                                    @if ($box->is_featured)
                                        <span class="badge bg-warning ms-2">مميز</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Product Card -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-plus text-success me-2"></i>
                                إضافة منتج جديد للبوكس
                            </h5>
                        </div>
                        <div class="card-body">
                            <form id="addProductForm" class="row g-3">
                                @csrf
                                <input type="hidden" name="box_id" value="{{ $box->id }}">

                                <div class="col-md-4">
                                    <label class="form-label">المنتج</label>
                                    <select name="product_id" class="form-select" required>
                                        <option value="">اختر المنتج</option>
                                        @foreach ($availableProducts as $product)
                                            <option value="{{ $product->id }}">
                                                {{ $product->name_ar }} - {{ number_format($product->price, 2) }} ج.م
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">الكمية</label>
                                    <input type="number" name="quantity" class="form-control" step="0.01" min="0.01"
                                        value="1" required>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">الوزن</label>
                                    <div class="row">
                                        <div class="col-8">
                                            <input type="number" name="weight" class="form-control" step="0.01"
                                                min="0" placeholder="0.5">
                                        </div>
                                        <div class="col-4">
                                            <select name="weight_unit" class="form-select">
                                                <option value="kg">كيلو</option>
                                                <option value="g">غرام</option>
                                                <option value="lb">رطل</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">النوع</label>
                                    <select name="is_required" class="form-select">
                                        <option value="1">مطلوب</option>
                                        <option value="0">اختياري</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-plus me-2"></i>إضافة
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Box Items Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-boxes text-primary me-2"></i>
                                منتجات البوكس ({{ $boxItems->count() }} منتج)
                            </h5>
                        </div>
                        <div class="card-body">
                            @if ($boxItems->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle" id="boxItemsTable">
                                        <thead>
                                            <tr>
                                                <th>ترتيب العرض</th>
                                                <th>المنتج</th>
                                                <th>الكمية</th>
                                                <th>الوزن</th>
                                                <th>النوع</th>
                                                <th>السعر</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody id="sortable">
                                            @foreach ($boxItems as $item)
                                                <tr data-item-id="{{ $item->id }}">
                                                    <td>
                                                        <i class="fas fa-grip-vertical text-muted"></i>
                                                        {{ $item->sort_order }}
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if ($item->product && $item->product->image)
                                                                <img src="{{ asset($item->product->image) }}"
                                                                    class="rounded me-2"
                                                                    style="width:40px;height:30px;object-fit:cover;">
                                                            @endif
                                                            <div>
                                                                <div class="fw-bold">
                                                                    {{ $item->product->name_ar ?? 'منتج محذوف' }}</div>
                                                                <small
                                                                    class="text-muted">{{ $item->product->name_en ?? '' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>
                                                        @if ($item->weight)
                                                            {{ $item->weight }} {{ $item->weight_unit }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge {{ $item->is_required ? 'bg-success' : 'bg-secondary' }}">
                                                            {{ $item->is_required ? 'مطلوب' : 'اختياري' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($item->product)
                                                            {{ number_format($item->product->price, 2) }} ج.م
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger btn-remove-item"
                                                            data-item-id="{{ $item->id }}"
                                                            data-product-name="{{ $item->product->name_ar ?? 'منتج محذوف' }}">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">لا توجد منتجات في هذا البوكس</h5>
                                    <p class="text-muted">أضف منتجات باستخدام النموذج أعلاه</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Remove Item Modal -->
    <div class="modal fade" id="removeItemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    هل أنت متأكد من حذف المنتج: <strong id="removeItemTitle"></strong> من البوكس؟
                    <p class="text-danger mt-2">لا يمكن التراجع عن هذه العملية.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmRemove">حذف</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let itemToRemove = null;

            // Add product form
            document.getElementById('addProductForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);

                fetch('{{ route('admin.box-items.add-product') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            box_id: formData.get('box_id'),
                            product_id: formData.get('product_id'),
                            quantity: formData.get('quantity'),
                            weight: formData.get('weight'),
                            weight_unit: formData.get('weight_unit'),
                            is_required: formData.get('is_required')
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload(); // Reload to show new item
                        } else {
                            alert(data.message || 'حدث خطأ');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('حدث خطأ في الإضافة');
                    });
            });

            // Remove item buttons
            document.querySelectorAll('.btn-remove-item').forEach(btn => {
                btn.addEventListener('click', function() {
                    itemToRemove = this.dataset.itemId;
                    document.getElementById('removeItemTitle').textContent = this.dataset
                        .productName;
                    new bootstrap.Modal(document.getElementById('removeItemModal')).show();
                });
            });

            // Confirm remove
            document.getElementById('confirmRemove').addEventListener('click', function() {
                if (itemToRemove) {
                    fetch('{{ route('admin.box-items.remove-product') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                box_id: {{ $box->id }},
                                product_id: itemToRemove
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload(); // Reload to remove item
                            } else {
                                alert(data.message || 'حدث خطأ');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('حدث خطأ في الحذف');
                        });
                }
            });

            // Sortable functionality
            if (document.getElementById('sortable')) {
                const sortable = Sortable.create(document.getElementById('sortable'), {
                    handle: '.fa-grip-vertical',
                    animation: 150,
                    onEnd: function(evt) {
                        const itemIds = Array.from(document.querySelectorAll('#sortable tr')).map(row =>
                            row.dataset.itemId);

                        fetch('{{ route('admin.box-items.update-sort-order') }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    item_ids: itemIds
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (!data.success) {
                                    alert(data.message || 'حدث خطأ في تحديث الترتيب');
                                    location.reload(); // Reload to reset order
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('حدث خطأ في تحديث الترتيب');
                                location.reload();
                            });
                    }
                });
            }
        });
    </script>
@endsection
