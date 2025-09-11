@extends('admin.layouts.main')

@section('title', 'إدارة منتجات البوكسات')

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
                                <li class="breadcrumb-item" aria-current="page">منتجات البوكسات</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">إدارة منتجات البوكسات</h2>
                                <p class="text-muted">إدارة المنتجات داخل كل بوكس</p>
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
                                        <i class="fas fa-boxes text-primary me-2"></i>
                                        منتجات البوكسات
                                    </h5>
                                </div>
                                <div class="col-md-6 text-end">
                                    <a href="{{ route('admin.box-items.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i> إضافة منتج للبوكس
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
                                        <div class="col-md-3">
                                            <select name="box_id" class="form-select">
                                                <option value="">جميع البوكسات</option>
                                                @foreach ($boxes as $box)
                                                    <option value="{{ $box->id }}"
                                                        {{ request('box_id') == $box->id ? 'selected' : '' }}>
                                                        {{ $box->name_ar }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <select name="product_id" class="form-select">
                                                <option value="">جميع المنتجات</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}"
                                                        {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                                        {{ $product->name_ar }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <select name="is_required" class="form-select">
                                                <option value="">جميع الأنواع</option>
                                                <option value="1"
                                                    {{ request('is_required') == '1' ? 'selected' : '' }}>مطلوب</option>
                                                <option value="0"
                                                    {{ request('is_required') == '0' ? 'selected' : '' }}>اختياري</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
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
                                            <th>البوكس</th>
                                            <th>المنتج</th>
                                            <th>الكمية</th>
                                            <th>النوع</th>
                                            <th>ترتيب العرض</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($boxItems as $item)
                                            <tr>
                                                <td>{{ $item->id }}</td>
                                                <td>
                                                    <div class="fw-bold">{{ $item->box->name_ar }}</div>
                                                    <small class="text-muted">{{ $item->box->size }}</small>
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
                                                    <span
                                                        class="badge {{ $item->is_required ? 'bg-success' : 'bg-secondary' }}">
                                                        {{ $item->is_required ? 'مطلوب' : 'اختياري' }}
                                                    </span>
                                                </td>
                                                <td>{{ $item->sort_order }}</td>
                                                <td>
                                                    <a href="{{ route('admin.box-items.edit', $item) }}"
                                                        class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger btn-delete"
                                                        data-id="{{ $item->id }}"
                                                        data-title="{{ $item->product->name_ar ?? 'منتج محذوف' }}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">لا توجد منتجات في البوكسات
                                                    حالياً</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($boxItems->hasPages())
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $boxItems->links() }}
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
                        هل أنت متأكد من حذف المنتج: <strong id="deleteItemTitle"></strong> من البوكس؟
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
                    form.action = `{{ url('admin/box-items') }}/${id}`;
                    new bootstrap.Modal(document.getElementById('deleteModal')).show();
                });
            });
        });
    </script>
@endsection
