@extends('admin.layouts.main')

@section('title', 'تعديل منتج البوكس')
@section('page-title', 'تعديل منتج البوكس')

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
                                <li class="breadcrumb-item"><a href="{{ route('admin.box-items.index') }}">منتجات
                                        البوكسات</a></li>
                                <li class="breadcrumb-item" aria-current="page">تعديل منتج البوكس</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">تعديل منتج البوكس</h2>
                                <p class="text-muted">تعديل بيانات المنتج في البوكس:
                                    {{ $boxItem->product->name_ar ?? 'منتج محذوف' }}</p>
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
                            <h5 class="mb-0">
                                <i class="fas fa-edit text-warning me-2"></i>
                                تعديل منتج البوكس
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.box-items.update', $boxItem) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Box Selection -->
                                <div class="mb-3">
                                    <label class="form-label">البوكس</label>
                                    <select name="box_id" class="form-select" required>
                                        <option value="">اختر البوكس</option>
                                        @foreach ($boxes as $boxOption)
                                            <option value="{{ $boxOption->id }}"
                                                {{ old('box_id', $boxItem->box_id) == $boxOption->id ? 'selected' : '' }}>
                                                {{ $boxOption->name_ar }} ({{ $boxOption->size }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('box_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Product Selection -->
                                <div class="mb-3">
                                    <label class="form-label">المنتج</label>
                                    <select name="product_id" class="form-select" required>
                                        <option value="">اختر المنتج</option>
                                        @foreach ($availableProducts as $product)
                                            <option value="{{ $product->id }}"
                                                {{ old('product_id', $boxItem->product_id) == $product->id ? 'selected' : '' }}>
                                                {{ $product->name_ar }} - {{ number_format($product->price, 2) }} ج.م
                                            </option>
                                        @endforeach
                                        @if ($boxItem->product)
                                            <option value="{{ $boxItem->product_id }}" selected>
                                                {{ $boxItem->product->name_ar }} -
                                                {{ number_format($boxItem->product->price, 2) }} ج.م (المنتج الحالي)
                                            </option>
                                        @endif
                                    </select>
                                    @error('product_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Quantity -->
                                <div class="mb-3">
                                    <label class="form-label">الكمية</label>
                                    <input type="number" name="quantity" class="form-control" step="0.01" min="0.01"
                                        value="{{ old('quantity', $boxItem->quantity) }}" required>
                                    @error('quantity')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Weight -->
                                <div class="mb-3">
                                    <label class="form-label">الوزن لكل وحدة</label>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <input type="number" name="weight" class="form-control" step="0.01"
                                                min="0" value="{{ old('weight', $boxItem->weight) }}"
                                                placeholder="مثال: 0.5">
                                        </div>
                                        <div class="col-md-4">
                                            <select name="weight_unit" class="form-select">
                                                <option value="kg"
                                                    {{ old('weight_unit', $boxItem->weight_unit ?? 'kg') == 'kg' ? 'selected' : '' }}>
                                                    كيلوغرام</option>
                                                <option value="g"
                                                    {{ old('weight_unit', $boxItem->weight_unit) == 'g' ? 'selected' : '' }}>
                                                    غرام</option>
                                                <option value="lb"
                                                    {{ old('weight_unit', $boxItem->weight_unit) == 'lb' ? 'selected' : '' }}>
                                                    رطل</option>
                                            </select>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">الوزن لكل وحدة من المنتج</small>
                                    @error('weight')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Required/Optional -->
                                <div class="mb-3">
                                    <label class="form-label">نوع المنتج في البوكس</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_required" value="1"
                                            id="required"
                                            {{ old('is_required', $boxItem->is_required) == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="required">
                                            مطلوب (Required) - يجب أن يكون موجود في البوكس
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_required" value="0"
                                            id="optional"
                                            {{ old('is_required', $boxItem->is_required) == '0' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="optional">
                                            اختياري (Optional) - يمكن للعميل اختياره أو عدم اختياره
                                        </label>
                                    </div>
                                    @error('is_required')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Sort Order -->
                                <div class="mb-3">
                                    <label class="form-label">ترتيب العرض</label>
                                    <input type="number" name="sort_order" class="form-control" min="1"
                                        value="{{ old('sort_order', $boxItem->sort_order) }}">
                                    <small class="form-text text-muted">ترتيب عرض المنتج في البوكس (الأرقام الأقل تظهر
                                        أولاً)</small>
                                    @error('sort_order')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <a href="{{ route('admin.box-items.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-right me-2"></i>
                                        إلغاء
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>
                                        تحديث المنتج في البوكس
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
