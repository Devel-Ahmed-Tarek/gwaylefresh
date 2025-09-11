@extends('admin.layouts.main')

@section('title', 'عرض البوكس')
@section('page-title', 'عرض البوكس')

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
                                <li class="breadcrumb-item" aria-current="page">عرض البوكس</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">عرض البوكس</h2>
                                <p class="text-muted">تفاصيل البوكس: {{ $box->name_ar }}</p>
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
                                        تفاصيل البوكس
                                    </h5>
                                </div>
                                <div class="col-md-6 text-end">
                                    <a href="{{ route('admin.boxes.items', $box) }}" class="btn btn-info">
                                        <i class="fas fa-boxes me-2"></i> إدارة المنتجات
                                    </a>
                                    <a href="{{ route('admin.boxes.sizes', $box) }}" class="btn btn-primary">
                                        <i class="fas fa-expand-arrows-alt me-2"></i> إدارة الأحجام
                                    </a>
                                    <a href="{{ route('admin.boxes.edit', $box) }}" class="btn btn-warning">
                                        <i class="fas fa-edit me-2"></i> تعديل
                                    </a>
                                    <a href="{{ route('admin.boxes.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-right me-2"></i> العودة
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Box Info -->
                                <div class="col-md-6">
                                    <h6 class="fw-bold mb-3">معلومات البوكس</h6>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">الاسم بالعربي:</label>
                                        <p class="text-muted">{{ $box->name_ar }}</p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">الاسم بالإنجليزي:</label>
                                        <p class="text-muted">{{ $box->name_en }}</p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">الحجم:</label>
                                        <span
                                            class="badge
                                            @switch($box->size)
                                                @case('small') bg-primary @break
                                                @case('medium') bg-success @break
                                                @case('large') bg-warning @break
                                                @case('extra_large') bg-danger @break
                                            @endswitch">
                                            @switch($box->size)
                                                @case('small')
                                                    صغير
                                                @break

                                                @case('medium')
                                                    متوسط
                                                @break

                                                @case('large')
                                                    كبير
                                                @break

                                                @case('extra_large')
                                                    كبير جداً
                                                @break
                                            @endswitch
                                        </span>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">السعر:</label>
                                        <p class="text-muted">{{ number_format($box->price, 2) }} ج.م</p>
                                    </div>

                                    @if ($box->sale_price)
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">السعر المخفض:</label>
                                            <p class="text-success">{{ number_format($box->sale_price, 2) }} ج.م</p>
                                        </div>
                                    @endif

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">ترتيب العرض:</label>
                                        <p class="text-muted">{{ $box->sort_order }}</p>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">الحالة:</label>
                                        <div class="d-flex gap-2">
                                            <span class="badge {{ $box->is_active ? 'bg-success' : 'bg-danger' }}">
                                                {{ $box->is_active ? 'نشط' : 'غير نشط' }}
                                            </span>
                                            @if ($box->is_featured)
                                                <span class="badge bg-warning">مميز</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Box Image -->
                                <div class="col-md-6">
                                    <h6 class="fw-bold mb-3">الصور</h6>

                                    @if ($box->image)
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">الصورة الرئيسية:</label>
                                            <img src="{{ asset($box->image) }}" class="img-fluid rounded"
                                                style="max-height: 200px;">
                                        </div>
                                    @endif

                                    @if ($box->gallery && count($box->gallery) > 0)
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">معرض الصور:</label>
                                            <div class="row">
                                                @foreach ($box->gallery as $img)
                                                    <div class="col-md-4 mb-2">
                                                        <img src="{{ asset($img) }}" class="img-fluid rounded"
                                                            style="height: 100px; object-fit: cover;">
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Descriptions -->
                            @if ($box->description_ar || $box->description_en)
                                <hr>
                                <div class="row">
                                    @if ($box->description_ar)
                                        <div class="col-md-6">
                                            <h6 class="fw-bold mb-3">الوصف بالعربي</h6>
                                            <p class="text-muted">{{ $box->description_ar }}</p>
                                        </div>
                                    @endif

                                    @if ($box->description_en)
                                        <div class="col-md-6">
                                            <h6 class="fw-bold mb-3">الوصف بالإنجليزي</h6>
                                            <p class="text-muted">{{ $box->description_en }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Box Items -->
                            @if ($box->boxItems && $box->boxItems->count() > 0)
                                <hr>
                                <h6 class="fw-bold mb-3">منتجات البوكس</h6>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>المنتج</th>
                                                <th>الكمية</th>
                                                <th>مطلوب</th>
                                                <th>السعر</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($box->boxItems as $item)
                                                <tr>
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
                                                    <td>
                                                        @if ($item->product)
                                                            {{ number_format($item->product->price, 2) }} ج.م
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <hr>
                                <div class="text-center py-4">
                                    <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">لا توجد منتجات في هذا البوكس</h5>
                                    <p class="text-muted">يمكنك إضافة منتجات من صفحة التعديل</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
