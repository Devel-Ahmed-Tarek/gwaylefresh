@extends('admin.layouts.main')

@section('title', 'إدارة المنتجات')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">إدارة المنتجات</h5>
                                <p class="text-muted mb-0">قائمة جميع المنتجات</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i> إضافة منتج جديد
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">قائمة المنتجات</h5>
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

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>الصورة</th>
                                            <th>الاسم (عربي)</th>
                                            <th>الاسم (English)</th>
                                            <th>التصنيف</th>
                                            <th>السعر</th>
                                            <th>المخزون</th>
                                            <th>الحالة</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($products as $product)
                                            <tr>
                                                <td>{{ $product->id }}</td>
                                                <td>
                                                    @if ($product->image)
                                                        <img src="{{ asset($product->image) }}" alt=""
                                                            class="rounded"
                                                            style="width:60px;height:40px;object-fit:cover;">
                                                    @else
                                                        <div class="bg-secondary rounded d-inline-block"
                                                            style="width:60px;height:40px;"></div>
                                                    @endif
                                                </td>
                                                <td>{{ $product->name_ar }}</td>
                                                <td>{{ $product->name_en }}</td>
                                                <td>{{ $product->category?->name_ar ?? '-' }}</td>
                                                <td>{{ number_format($product->price, 2) }}</td>
                                                <td>{{ $product->stock_quantity }}</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input toggle-status" type="checkbox"
                                                            data-id="{{ $product->id }}"
                                                            {{ $product->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label">
                                                            {{ $product->is_active ? 'نشط' : 'غير نشط' }}
                                                        </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.products.edit', $product) }}"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="ti ti-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger btn-delete"
                                                        data-id="{{ $product->id }}"
                                                        data-title="{{ $product->name_ar }}">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">لا توجد منتجات حالياً</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($products->hasPages())
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $products->links() }}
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
                        هل أنت متأكد من حذف المنتج: <strong id="deleteItemTitle"></strong> ؟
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
                    form.action = `{{ url('admin/products') }}/${id}`;
                    new bootstrap.Modal(document.getElementById('deleteModal')).show();
                });
            });

            // Optional: toggle status via AJAX
            document.querySelectorAll('.toggle-status').forEach(function(toggle) {
                toggle.addEventListener('change', function() {
                    const id = this.dataset.id;
                    const isActive = this.checked ? 1 : 0;

                    fetch(`{{ url('admin/products/toggle-status') }}/${id}`, {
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
