@extends('admin.layouts.main')

@section('title', 'إدارة مناطق التوصيل')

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
                                <li class="breadcrumb-item" aria-current="page">إدارة مناطق التوصيل</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">إدارة مناطق التوصيل</h2>
                                <p class="text-muted">قائمة جميع مناطق التوصيل المتاحة</p>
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
                                        <i class="fas fa-map-marker-alt text-success me-2"></i>
                                        قائمة مناطق التوصيل
                                    </h5>
                                </div>
                                <div class="col-md-6 text-end">
                                    <a href="{{ route('admin.delivery-zones.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i> إضافة منطقة جديدة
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

                            <!-- Search -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <form method="GET" class="row g-3">
                                        <div class="col-md-10">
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
                                            <th>اسم المنطقة</th>
                                            <th>رسوم التوصيل</th>
                                            <th>الحد الأدنى للتوصيل المجاني</th>
                                            <th>وقت التوصيل</th>
                                            <th>الحالة</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($deliveryZones as $zone)
                                            <tr>
                                                <td>{{ $zone->id }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ $zone->name }}</div>
                                                    @if ($zone->description)
                                                        <small class="text-muted">{{ $zone->description }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ number_format($zone->delivery_fee, 2) }} ج.م</td>
                                                <td>{{ number_format($zone->free_delivery_minimum, 2) }} ج.م</td>
                                                <td>{{ $zone->delivery_time }}</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input toggle-status" type="checkbox"
                                                            data-id="{{ $zone->id }}"
                                                            {{ $zone->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label">
                                                            {{ $zone->is_active ? 'نشط' : 'غير نشط' }}
                                                        </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.delivery-zones.edit', $zone) }}"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger btn-delete"
                                                        data-id="{{ $zone->id }}" data-title="{{ $zone->name }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">لا توجد مناطق توصيل حالياً
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($deliveryZones->hasPages())
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $deliveryZones->links() }}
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
                        هل أنت متأكد من حذف منطقة التوصيل: <strong id="deleteItemTitle"></strong> ؟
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
                    form.action = `{{ url('admin/delivery-zones') }}/${id}`;
                    new bootstrap.Modal(document.getElementById('deleteModal')).show();
                });
            });

            // Optional: toggle status via AJAX
            document.querySelectorAll('.toggle-status').forEach(function(toggle) {
                toggle.addEventListener('change', function() {
                    const id = this.dataset.id;
                    const isActive = this.checked ? 1 : 0;

                    fetch(`{{ url('admin/delivery-zones/toggle-status') }}/${id}`, {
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
