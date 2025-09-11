@extends('admin.layouts.main')

@section('title', 'تعديل البوكس')
@section('page-title', 'تعديل البوكس')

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
                                <li class="breadcrumb-item" aria-current="page">تعديل البوكس</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">تعديل البوكس</h2>
                                <p class="text-muted">تعديل بيانات البوكس: {{ $box->name_ar }}</p>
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
                                تعديل البوكس
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.boxes.update', $box) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- Names -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الاسم بالعربي</label>
                                        <input type="text" name="name_ar" class="form-control"
                                            value="{{ old('name_ar', $box->name_ar) }}">
                                        @error('name_ar')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الاسم بالإنجليزي</label>
                                        <input type="text" name="name_en" class="form-control"
                                            value="{{ old('name_en', $box->name_en) }}">
                                        @error('name_en')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Descriptions -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الوصف بالعربي</label>
                                        <textarea name="description_ar" class="form-control" rows="3">{{ old('description_ar', $box->description_ar) }}</textarea>
                                        @error('description_ar')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الوصف بالإنجليزي</label>
                                        <textarea name="description_en" class="form-control" rows="3">{{ old('description_en', $box->description_en) }}</textarea>
                                        @error('description_en')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Size & Price -->
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">الحجم</label>
                                        <select name="size" class="form-select">
                                            <option value="">اختر الحجم</option>
                                            <option value="small"
                                                {{ old('size', $box->size) == 'small' ? 'selected' : '' }}>صغير</option>
                                            <option value="medium"
                                                {{ old('size', $box->size) == 'medium' ? 'selected' : '' }}>متوسط</option>
                                            <option value="large"
                                                {{ old('size', $box->size) == 'large' ? 'selected' : '' }}>كبير</option>
                                            <option value="extra_large"
                                                {{ old('size', $box->size) == 'extra_large' ? 'selected' : '' }}>كبير جداً
                                            </option>
                                        </select>
                                        @error('size')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">السعر</label>
                                        <input type="number" name="price" class="form-control" step="0.01"
                                            value="{{ old('price', $box->price) }}">
                                        @error('price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">السعر المخفض</label>
                                        <input type="number" name="sale_price" class="form-control" step="0.01"
                                            value="{{ old('sale_price', $box->sale_price) }}">
                                        @error('sale_price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Sort Order -->
                                <div class="mb-3">
                                    <label class="form-label">ترتيب العرض</label>
                                    <input type="number" name="sort_order" class="form-control"
                                        value="{{ old('sort_order', $box->sort_order) }}">
                                    @error('sort_order')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Image -->
                                <div class="mb-3">
                                    <label class="form-label">الصورة الرئيسية</label>
                                    <input type="file" name="image" class="form-control">
                                    @if ($box->image)
                                        <img src="{{ asset($box->image) }}" class="mt-2 rounded"
                                            style="width:120px;height:80px;object-fit:cover;">
                                    @endif
                                    @error('image')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Gallery -->
                                <div class="mb-3">
                                    <label class="form-label">معرض الصور</label>
                                    <input type="file" name="gallery[]" class="form-control" multiple>
                                    @if ($box->gallery)
                                        <div class="mt-2 d-flex flex-wrap">
                                            @foreach ($box->gallery as $img)
                                                <img src="{{ asset($img) }}" class="rounded me-1 mb-1"
                                                    style="width:80px;height:60px;object-fit:cover;">
                                            @endforeach
                                        </div>
                                    @endif
                                    @error('gallery')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Checkboxes -->
                                <div class="mb-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                        {{ old('is_active', $box->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label">نشط</label>
                                </div>
                                <div class="mb-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                                        {{ old('is_featured', $box->is_featured) ? 'checked' : '' }}>
                                    <label class="form-check-label">مميز</label>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.boxes.items', $box) }}" class="btn btn-info">
                                            <i class="fas fa-boxes me-2"></i>
                                            إدارة منتجات البوكس
                                        </a>
                                        <a href="{{ route('admin.boxes.sizes', $box) }}" class="btn btn-primary">
                                            <i class="fas fa-expand-arrows-alt me-2"></i>
                                            إدارة أحجام البوكس
                                        </a>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.boxes.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-right me-2"></i>
                                            إلغاء
                                        </a>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-save me-2"></i>
                                            تحديث البوكس
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
