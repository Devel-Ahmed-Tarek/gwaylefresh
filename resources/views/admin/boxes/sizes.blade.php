@extends('admin.layouts.app')

@section('title', 'أحجام الصندوق: ' . $box->name_ar)

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">أحجام الصندوق: {{ $box->name_ar }}</h4>
                        <div class="btn-group">
                            <a href="{{ route('admin.box-sizes.create', ['box_id' => $box->id]) }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> إضافة حجم جديد
                            </a>
                            <a href="{{ route('admin.boxes.show', $box) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> عرض الصندوق
                            </a>
                            <a href="{{ route('admin.boxes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> العودة
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($boxSizes->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>اسم الحجم</th>
                                            <th>كود الحجم</th>
                                            <th>السعر</th>
                                            <th>مضاعف الوزن</th>
                                            <th>الوزن المتوقع</th>
                                            <th>الحالة</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($boxSizes as $boxSize)
                                            <tr>
                                                <td>{{ $boxSize->id }}</td>
                                                <td>{{ $boxSize->size_name }}</td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $boxSize->size_code }}</span>
                                                </td>
                                                <td>
                                                    @if ($boxSize->sale_price && $boxSize->sale_price < $boxSize->price)
                                                        <span
                                                            class="text-decoration-line-through text-muted">{{ number_format($boxSize->price, 2) }}
                                                            ج.م</span>
                                                        <br>
                                                        <span
                                                            class="text-success fw-bold">{{ number_format($boxSize->sale_price, 2) }}
                                                            ج.م</span>
                                                    @else
                                                        <span class="fw-bold">{{ number_format($boxSize->price, 2) }}
                                                            ج.م</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $boxSize->weight_multiplier }}x</span>
                                                </td>
                                                <td>
                                                    @if ($boxSize->total_weight)
                                                        {{ $boxSize->total_weight }} {{ $boxSize->weight_unit }}
                                                    @else
                                                        <span class="text-muted">متغير</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input toggle-status" type="checkbox"
                                                            data-id="{{ $boxSize->id }}"
                                                            {{ $boxSize->is_active ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('admin.box-sizes.show', $boxSize) }}"
                                                            class="btn btn-sm btn-outline-info">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('admin.box-sizes.edit', $boxSize) }}"
                                                            class="btn btn-sm btn-outline-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger delete-btn"
                                                            data-id="{{ $boxSize->id }}"
                                                            data-name="{{ $boxSize->size_name }}">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <h5>لا توجد أحجام لهذا الصندوق</h5>
                                    <p>ابدأ بإضافة أحجام جديدة للصندوق</p>
                                    <a href="{{ route('admin.box-sizes.create', ['box_id' => $box->id]) }}"
                                        class="btn btn-primary">
                                        <i class="fas fa-plus"></i> إضافة حجم جديد
                                    </a>
                                </div>
                            </div>
                        @endif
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
                            // Success message
                            console.log('Status updated successfully');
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
