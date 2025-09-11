@extends('admin.layouts.main')

@section('title', 'تعديل التصنيف')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <ul class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">الرئيسية</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">التصنيفات</a>
                                </li>
                                <li class="breadcrumb-item active">تعديل التصنيف</li>
                            </ul>

                            <div class="page-header-title mt-2">
                                <h2 class="mb-0">تعديل: {{ $category->name_ar }}</h2>
                                <p class="text-muted mb-0">قم بتعديل بيانات التصنيف</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card / Form -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">تعديل بيانات التصنيف</h5>
                        </div>
                        <div class="card-body">

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('admin.categories.update', $category) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <x-input id="name_ar" name="name_ar" label="الاسم (عربي) *" :value="old('name_ar', $category->name_ar)"
                                            required />
                                    </div>

                                    <div class="col-md-6">
                                        <x-input id="name_en" name="name_en" label="الاسم (English) *" :value="old('name_en', $category->name_en)"
                                            required />
                                    </div>

                                    <div class="col-md-12">
                                        <x-textarea id="description_ar" name="description_ar"
                                            label="الوصف (عربي)">{{ old('description_ar', $category->description_ar) }}</x-textarea>
                                    </div>

                                    <div class="col-md-12">
                                        <x-textarea id="description_en" name="description_en"
                                            label="الوصف (English)">{{ old('description_en', $category->description_en) }}</x-textarea>
                                    </div>

                                    <div class="col-md-4">
                                        @if ($category->image)
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/' . $category->image) }}" alt="current"
                                                    style="width:120px;height:80px;object-fit:cover;" class="rounded">
                                            </div>
                                        @endif
                                        <x-input-file id="image" name="image" label="تغيير الصورة" accept="image/*" />
                                    </div>

                                    <div class="col-md-3">
                                        <x-input id="sort_order" name="sort_order" type="number" label="الترتيب"
                                            :value="old('sort_order', $category->sort_order)" />
                                    </div>

                                    <div class="col-md-5 d-flex align-items-center">
                                        <x-checkbox id="is_active" name="is_active" label="مفعل" :checked="old('is_active', $category->is_active)" />
                                    </div>
                                </div>

                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                                        <i class="ti ti-save me-1"></i> تحديث
                                    </button>
                                    <a href="{{ route('admin.categories.index') }}"
                                        class="btn btn-outline-secondary rounded-pill px-4 ms-2">إلغاء</a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
