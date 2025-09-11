@extends('admin.layouts.main')

@section('title', 'إضافة تصنيف جديد')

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
                                <li class="breadcrumb-item active">إضافة تصنيف جديد</li>
                            </ul>

                            <div class="page-header-title mt-2">
                                <h2 class="mb-0">إضافة تصنيف جديد</h2>
                                <p class="text-muted">أضف تصنيف جديد ليظهر في المتجر</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card / Form -->
            <div class="row">
                <div class="col-10">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">تفاصيل التصنيف</h5>
                        </div>
                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('admin.categories.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <x-input id="name_ar" name="name_ar" label="الاسم (عربي) *" :value="old('name_ar')"
                                            required />
                                    </div>

                                    <div class="col-md-6">
                                        <x-input id="name_en" name="name_en" label="الاسم (English) *" :value="old('name_en')"
                                            required />
                                    </div>

                                    <div class="col-md-12">
                                        <x-textarea id="description_ar" name="description_ar"
                                            label="الوصف (عربي)">{{ old('description_ar') }}</x-textarea>
                                    </div>

                                    <div class="col-md-12">
                                        <x-textarea id="description_en" name="description_en"
                                            label="الوصف (English)">{{ old('description_en') }}</x-textarea>
                                    </div>

                                    <div class="col-md-6">
                                        <x-input-file id="image" name="image" label="الصورة" accept="image/*" />
                                    </div>

                                    <div class="col-md-3">
                                        <x-input id="sort_order" name="sort_order" type="number" label="الترتيب"
                                            :value="old('sort_order', 0)" />
                                    </div>

                                    <div class="col-md-3 d-flex align-items-center">
                                        <x-checkbox id="is_active" name="is_active" label="مفعل" :checked="old('is_active', 1)" />
                                    </div>
                                </div>

                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                                        <i class="ti ti-save me-1"></i> حفظ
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

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Preview image for create page (optional)
            const imageInput = document.getElementById('image');
            if (imageInput) {
                imageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    if (!file.type.startsWith('image/')) {
                        alert('اختر صورة صحيحة');
                        e.target.value = '';
                        return;
                    }
                    // You can add preview DOM here if you want
                });
            }
        });
    </script>
@endsection
