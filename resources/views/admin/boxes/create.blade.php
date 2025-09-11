@extends('admin.layouts.main')

@section('title', 'إضافة بوكس جديد')
@section('page-title', 'إضافة بوكس جديد')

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
                                <li class="breadcrumb-item" aria-current="page">إضافة بوكس جديد</li>
                            </ul>
                        </div>
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h2 class="mb-0">إضافة بوكس جديد</h2>
                                <p class="text-muted">أضف بوكس جديد إلى متجر جوايل فرش</p>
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
                                <i class="fas fa-plus text-success me-2"></i>
                                إضافة بوكس جديد
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.boxes.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Names -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الاسم بالعربي</label>
                                        <input type="text" name="name_ar" class="form-control"
                                            value="{{ old('name_ar') }}">
                                        @error('name_ar')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الاسم بالإنجليزي</label>
                                        <input type="text" name="name_en" class="form-control"
                                            value="{{ old('name_en') }}">
                                        @error('name_en')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Descriptions -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الوصف بالعربي</label>
                                        <textarea name="description_ar" class="form-control" rows="3">{{ old('description_ar') }}</textarea>
                                        @error('description_ar')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الوصف بالإنجليزي</label>
                                        <textarea name="description_en" class="form-control" rows="3">{{ old('description_en') }}</textarea>
                                        @error('description_en')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Status & Order -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">الحالة</label>
                                        <select name="is_active" class="form-select">
                                            <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>نشط
                                            </option>
                                            <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>غير نشط
                                            </option>
                                        </select>
                                        @error('is_active')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">مميز</label>
                                        <select name="is_featured" class="form-select">
                                            <option value="0" {{ old('is_featured', 0) == 0 ? 'selected' : '' }}>عادي
                                            </option>
                                            <option value="1" {{ old('is_featured') == 1 ? 'selected' : '' }}>مميز
                                            </option>
                                        </select>
                                        @error('is_featured')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Sort Order -->
                                <div class="mb-3">
                                    <label class="form-label">ترتيب العرض</label>
                                    <input type="number" name="sort_order" class="form-control"
                                        value="{{ old('sort_order', 1) }}">
                                    @error('sort_order')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Image -->
                                <div class="mb-3">
                                    <label class="form-label">الصورة الرئيسية</label>
                                    <input type="file" name="image" class="form-control">
                                    @error('image')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Gallery -->
                                <div class="mb-3">
                                    <label class="form-label">معرض الصور</label>
                                    <input type="file" name="gallery[]" class="form-control" multiple>
                                    @error('gallery')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <!-- Checkboxes -->
                                <div class="mb-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                        {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label">نشط</label>
                                </div>
                                <div class="mb-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1"
                                        {{ old('is_featured') ? 'checked' : '' }}>
                                    <label class="form-check-label">مميز</label>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <a href="{{ route('admin.boxes.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-right me-2"></i>
                                        إلغاء
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>
                                        حفظ البوكس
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
