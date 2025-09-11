@extends('admin.layouts.app')

@section('title', 'عرض حجم الصندوق')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">عرض حجم الصندوق: {{ $boxSize->size_name }}</h4>
                        <div class="btn-group">
                            <a href="{{ route('admin.box-sizes.edit', $boxSize) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            <a href="{{ route('admin.box-sizes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> العودة
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Basic Information -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">المعلومات الأساسية</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">الصندوق:</label>
                                                <p class="text-muted">{{ $boxSize->box->name_ar }}</p>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">اسم الحجم:</label>
                                                <p class="text-muted">{{ $boxSize->size_name }}</p>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">كود الحجم:</label>
                                                <span class="badge bg-secondary">{{ $boxSize->size_code }}</span>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">ترتيب العرض:</label>
                                                <p class="text-muted">{{ $boxSize->sort_order }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pricing Information -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">معلومات التسعير</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">السعر الأساسي:</label>
                                                <p class="text-muted">{{ number_format($boxSize->price, 2) }} ج.م</p>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">السعر المخفض:</label>
                                                @if ($boxSize->sale_price)
                                                    <p class="text-success">{{ number_format($boxSize->sale_price, 2) }} ج.م
                                                    </p>
                                                @else
                                                    <p class="text-muted">غير محدد</p>
                                                @endif
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">السعر الحالي:</label>
                                                <p class="fw-bold text-primary">
                                                    {{ number_format($boxSize->current_price, 2) }} ج.م</p>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">نسبة الخصم:</label>
                                                @if ($boxSize->discount_percentage)
                                                    <p class="text-success">{{ $boxSize->discount_percentage }}%</p>
                                                @else
                                                    <p class="text-muted">لا يوجد خصم</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Weight Information -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">معلومات الوزن</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">مضاعف الوزن:</label>
                                                <span class="badge bg-info">{{ $boxSize->weight_multiplier }}x</span>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">الوزن المتوقع:</label>
                                                @if ($boxSize->total_weight)
                                                    <p class="text-muted">{{ $boxSize->total_weight }}
                                                        {{ $boxSize->weight_unit }}</p>
                                                @else
                                                    <p class="text-muted">متغير حسب المحتويات</p>
                                                @endif
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">وحدة الوزن:</label>
                                                <p class="text-muted">{{ $boxSize->weight_unit }}</p>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">الوزن المحسوب:</label>
                                                <p class="text-muted">{{ $boxSize->getTotalCalculatedWeight() }}
                                                    {{ $boxSize->weight_unit }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Box Items -->
                                @if ($boxSize->box->boxItems->count() > 0)
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">محتويات الصندوق</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>المنتج</th>
                                                            <th>الكمية</th>
                                                            <th>الوزن الأساسي</th>
                                                            <th>الوزن لكل وحدة</th>
                                                            <th>الوزن المحسوب</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($boxSize->box->boxItems as $item)
                                                            <tr>
                                                                <td>{{ $item->product->name_ar }}</td>
                                                                <td>{{ $item->quantity }}</td>
                                                                <td>{{ $item->base_weight ?? 'غير محدد' }}
                                                                    {{ $item->weight_unit ?? 'kg' }}</td>
                                                                <td>{{ $item->weight_per_unit ?? 'غير محدد' }}
                                                                    {{ $item->weight_unit ?? 'kg' }}</td>
                                                                <td>{{ $boxSize->getCalculatedWeightForItem($item) }}
                                                                    {{ $boxSize->weight_unit }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <!-- Status -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">الحالة والإعدادات</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">الحالة:</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input toggle-status" type="checkbox"
                                                    data-id="{{ $boxSize->id }}"
                                                    {{ $boxSize->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label">
                                                    {{ $boxSize->is_active ? 'نشط' : 'غير نشط' }}
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">مميز:</label>
                                            <p class="text-muted">
                                                @if ($boxSize->is_featured)
                                                    <span class="badge bg-warning">مميز</span>
                                                @else
                                                    <span class="badge bg-secondary">عادي</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Descriptions -->
                                @if ($boxSize->description_ar || $boxSize->description_en)
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">الوصف</h5>
                                        </div>
                                        <div class="card-body">
                                            @if ($boxSize->description_ar)
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">الوصف بالعربية:</label>
                                                    <p class="text-muted">{{ $boxSize->description_ar }}</p>
                                                </div>
                                            @endif

                                            @if ($boxSize->description_en)
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">الوصف بالإنجليزية:</label>
                                                    <p class="text-muted">{{ $boxSize->description_en }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <!-- Actions -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">الإجراءات</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('admin.box-sizes.edit', $boxSize) }}"
                                                class="btn btn-warning">
                                                <i class="fas fa-edit"></i> تعديل الحجم
                                            </a>
                                            <a href="{{ route('admin.boxes.show', $boxSize->box) }}"
                                                class="btn btn-info">
                                                <i class="fas fa-eye"></i> عرض الصندوق
                                            </a>
                                            <button type="button" class="btn btn-danger delete-btn"
                                                data-id="{{ $boxSize->id }}" data-name="{{ $boxSize->size_name }}">
                                                <i class="fas fa-trash"></i> حذف الحجم
                                            </button>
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

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>هل أنت متأكد من حذف هذا الحجم؟</p>
                    <p class="text-muted">سيتم حذف جميع البيانات المرتبطة بهذا الحجم.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">حذف</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Toggle status
        document.querySelectorAll('.toggle-status').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                const id = this.dataset.id;
                const isActive = this.checked ? 1 : 0;

                fetch(`/admin/box-sizes/${id}/toggle-status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify({
                            is_active: isActive
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update label
                            const label = this.nextElementSibling;
                            label.textContent = this.checked ? 'نشط' : 'غير نشط';
                        } else {
                            // Revert checkbox state
                            this.checked = !this.checked;
                            alert('حدث خطأ في تحديث الحالة');
                        }
                    })
                    .catch(error => {
                        // Revert checkbox state
                        this.checked = !this.checked;
                        alert('حدث خطأ في تحديث الحالة');
                    });
            });
        });

        // Delete functionality
        document.querySelectorAll('.delete-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const name = this.dataset.name;

                document.getElementById('deleteForm').action = `/admin/box-sizes/${id}`;
                document.querySelector('#deleteModal .modal-body p').textContent =
                    `هل أنت متأكد من حذف حجم "${name}"؟`;

                new bootstrap.Modal(document.getElementById('deleteModal')).show();
            });
        });
    </script>
@endpush
