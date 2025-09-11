@extends('admin.layouts.main')

@section('title', 'أحجام البوكس')
@section('page-title', 'أحجام البوكس')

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
                                <li class="breadcrumb-item" aria-current="page">أحجام البوكس: {{ $box->name_ar }}</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">أحجام البوكس: {{ $box->name_ar }}</h2>
                                <p class="text-muted">إدارة الأحجام المختلفة للبوكس</p>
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

            <!-- Add Size Card -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-plus text-success me-2"></i>
                                إضافة حجم جديد للبوكس
                            </h5>
                        </div>
                        <div class="card-body">
                            <form id="addSizeForm" class="row g-3">
                                @csrf
                                <input type="hidden" name="box_id" value="{{ $box->id }}">

                                <div class="col-md-3">
                                    <label class="form-label">كود الحجم</label>
                                    <select name="size_code" class="form-select" required>
                                        <option value="">اختر كود الحجم</option>
                                        @foreach ($availableSizeCodes as $sizeCode)
                                            <option value="{{ $sizeCode }}">
                                                {{ ucfirst($sizeCode) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">السعر</label>
                                    <input type="number" name="price" class="form-control" step="0.01" min="0"
                                        required>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">سعر التخفيض</label>
                                    <input type="number" name="sale_price" class="form-control" step="0.01"
                                        min="0">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">الوصف</label>
                                    <input type="text" name="description_ar" class="form-control"
                                        placeholder="وصف الحجم">
                                </div>

                                <div class="col-md-2">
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

            <!-- Box Sizes Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">
                                <i class="fas fa-expand-arrows-alt text-primary me-2"></i>
                                أحجام البوكس ({{ $boxSizes->count() }} حجم)
                            </h5>
                        </div>
                        <div class="card-body">
                            @if ($boxSizes->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle" id="boxSizesTable">
                                        <thead>
                                            <tr>
                                                <th>ترتيب العرض</th>
                                                <th>اسم الحجم</th>
                                                <th>كود الحجم</th>
                                                <th>السعر</th>
                                                <th>سعر التخفيض</th>
                                                <th>الحالة</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody id="sortable">
                                            @foreach ($boxSizes as $size)
                                                <tr data-size-id="{{ $size->id }}">
                                                    <td>
                                                        <i class="fas fa-grip-vertical text-muted"></i>
                                                        {{ $size->sort_order }}
                                                    </td>
                                                    <td>
                                                        <div class="fw-bold">{{ $size->size_name }}</div>
                                                        @if ($size->description_ar)
                                                            <small class="text-muted">{{ $size->description_ar }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $size->size_code }}</span>
                                                    </td>
                                                    <td>{{ number_format($size->price, 2) }} ج.م</td>
                                                    <td>
                                                        @if ($size->sale_price)
                                                            <span
                                                                class="text-success">{{ number_format($size->sale_price, 2) }}
                                                                ج.م</span>
                                                            <br><small class="text-muted">خصم
                                                                {{ $size->discount_percentage }}%</small>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-1">
                                                            @if ($size->is_active)
                                                                <span class="badge bg-success">نشط</span>
                                                            @else
                                                                <span class="badge bg-secondary">غير نشط</span>
                                                            @endif
                                                            @if ($size->is_featured)
                                                                <span class="badge bg-warning">مميز</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.box-sizes.edit', $size) }}"
                                                            class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-danger btn-remove-size"
                                                            data-size-id="{{ $size->id }}"
                                                            data-size-name="{{ $size->size_name }}">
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
                                    <i class="fas fa-expand-arrows-alt fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">لا توجد أحجام لهذا البوكس</h5>
                                    <p class="text-muted">أضف أحجام باستخدام النموذج أعلاه</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Remove Size Modal -->
    <div class="modal fade" id="removeSizeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    هل أنت متأكد من حذف الحجم: <strong id="removeSizeTitle"></strong> من البوكس؟
                    <p class="text-danger mt-2">لا يمكن التراجع عن هذه العملية.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmRemoveSize">حذف</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let sizeToRemove = null;

            // Add size form
            document.getElementById('addSizeForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);

                fetch('{{ route('admin.box-sizes.add-size') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            box_id: formData.get('box_id'),
                            size_code: formData.get('size_code'),
                            price: formData.get('price'),
                            sale_price: formData.get('sale_price'),
                            description_ar: formData.get('description_ar'),
                            description_en: formData.get('description_en'),
                            is_active: true,
                            is_featured: false
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload(); // Reload to show new size
                        } else {
                            alert(data.message || 'حدث خطأ');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('حدث خطأ في الإضافة');
                    });
            });

            // Remove size buttons
            document.querySelectorAll('.btn-remove-size').forEach(btn => {
                btn.addEventListener('click', function() {
                    sizeToRemove = this.dataset.sizeId;
                    document.getElementById('removeSizeTitle').textContent = this.dataset.sizeName;
                    new bootstrap.Modal(document.getElementById('removeSizeModal')).show();
                });
            });

            // Confirm remove
            document.getElementById('confirmRemoveSize').addEventListener('click', function() {
                if (sizeToRemove) {
                    // Get size code from the row
                    const sizeRow = document.querySelector(`[data-size-id="${sizeToRemove}"]`);
                    const sizeCode = sizeRow.querySelector('.badge').textContent.trim();

                    fetch('{{ route('admin.box-sizes.remove-size') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                box_id: {{ $box->id }},
                                size_code: sizeCode
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload(); // Reload to remove size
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
                        const sizeIds = Array.from(document.querySelectorAll('#sortable tr')).map(row =>
                            row.dataset.sizeId);

                        fetch('{{ route('admin.box-sizes.update-sort-order') }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    size_ids: sizeIds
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
