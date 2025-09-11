@extends('admin.layouts.main')

@section('title', 'إدارة البوكسات')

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
                                <li class="breadcrumb-item" aria-current="page">إدارة البوكسات</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">إدارة البوكسات</h2>
                                <p class="text-muted">قائمة جميع البوكسات المتاحة</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">
                                        <i class="fas fa-gift text-success me-2"></i>
                                        قائمة البوكسات
                                    </h5>
                                </div>
                                <div class="col-md-6 text-end">
                                    <a href="{{ route('admin.boxes.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i> إضافة بوكس جديد
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">

                            {{-- Alerts --}}
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <!-- Search and Filters -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <form method="GET" class="row g-3">
                                        <div class="col-md-4">
                                            <select name="is_active" class="form-select">
                                                <option value="">جميع الحالات</option>
                                                <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>
                                                    نشط</option>
                                                <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>
                                                    غير نشط</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="search" placeholder="البحث..."
                                                value="{{ request('search') }}" class="form-control">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-search me-2"></i>بحث
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>الصورة</th>
                                            <th>اسم البوكس (عربي)</th>
                                            <th>اسم البوكس (English)</th>
                                            <th>الأحجام</th>
                                            <th>ترتيب العرض</th>
                                            <th>الحالة</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($boxes as $box)
                                            <tr>
                                                <td>{{ $box->id }}</td>
                                                <td>
                                                    @if ($box->image)
                                                        <img src="{{ asset($box->image) }}" alt="" class="rounded"
                                                            style="width:60px;height:40px;object-fit:cover;">
                                                    @else
                                                        <div class="bg-secondary rounded d-inline-block"
                                                            style="width:60px;height:40px;"></div>
                                                    @endif
                                                </td>
                                                <td>{{ $box->name_ar }}</td>
                                                <td>{{ $box->name_en }}</td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ $box->availableSizes->count() }} أحجام
                                                    </span>
                                                </td>
                                                <td>{{ $box->sort_order }}</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input toggle-status" type="checkbox"
                                                            data-id="{{ $box->id }}"
                                                            {{ $box->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label">
                                                            {{ $box->is_active ? 'نشط' : 'غير نشط' }}
                                                        </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.boxes.show', $box) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.boxes.items', $box) }}"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="fas fa-boxes"></i>
                                                    </a>
                                                    <a href="{{ route('admin.boxes.sizes', $box) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fas fa-expand-arrows-alt"></i>
                                                    </a>
                                                    <a href="{{ route('admin.boxes.edit', $box) }}"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger btn-delete"
                                                        data-id="{{ $box->id }}" data-title="{{ $box->name_ar }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">لا توجد بوكسات حالياً</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($boxes->hasPages())
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $boxes->links() }}
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">تأكيد الحذف</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        هل أنت متأكد من حذف البوكس: <strong id="deleteItemTitle"></strong> ؟
                        <p class="text-danger mt-2">لا يمكن التراجع عن هذه العملية.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-danger">حذف</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // delete button -> open modal and set form action
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const title = this.dataset.title;
                    document.getElementById('deleteItemTitle').textContent = title;
                    const form = document.getElementById('deleteForm');
                    form.action = `{{ url('admin/boxes') }}/${id}`;
                    new bootstrap.Modal(document.getElementById('deleteModal')).show();
                });
            });

            // Optional: toggle status via AJAX
            document.querySelectorAll('.toggle-status').forEach(function(toggle) {
                toggle.addEventListener('change', function() {
                    const id = this.dataset.id;
                    const isActive = this.checked ? 1 : 0;

                    fetch(`{{ url('admin/boxes/toggle-status') }}/${id}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                is_active: isActive
                            })
                        }).then(res => res.json())
                        .then(data => {
                            if (!data.success) {
                                alert(data.message || 'حدث خطأ');
                                this.checked = !this.checked; // revert
                            }
                        }).catch(err => {
                            console.error(err);
                            alert('فشل تحديث الحالة');
                            this.checked = !this.checked;
                        });
                });
            });
        });
    </script>
@endsection
