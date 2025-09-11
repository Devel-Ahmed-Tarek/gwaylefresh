@extends('admin.layouts.main')

@section('title', 'إنشاء صلاحية جديدة')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">إنشاء صلاحية جديدة</h5>
                                <p class="text-muted mb-0">إضافة صلاحية جديدة للنظام</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.roles-permissions.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-left"></i> العودة
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">بيانات الصلاحية</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.roles-permissions.store-permission') }}">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">اسم الصلاحية</label>
                                            <input type="text" class="form-control" id="name" name="name"
                                                value="{{ old('name') }}" required placeholder="مثال: orders.create">
                                            <div class="form-text">
                                                استخدم النقطة (.) لفصل المجموعة عن العملية، مثال: orders.create
                                            </div>
                                            @error('name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> إنشاء الصلاحية
                                        </button>
                                        <a href="{{ route('admin.roles-permissions.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> إلغاء
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- أمثلة على الصلاحيات -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">أمثلة على الصلاحيات</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>الطلبات</h6>
                                    <ul class="list-unstyled">
                                        <li><code>orders.view</code> - عرض الطلبات</li>
                                        <li><code>orders.create</code> - إنشاء طلب</li>
                                        <li><code>orders.edit</code> - تعديل طلب</li>
                                        <li><code>orders.delete</code> - حذف طلب</li>
                                        <li><code>orders.update_status</code> - تحديث حالة الطلب</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>المنتجات</h6>
                                    <ul class="list-unstyled">
                                        <li><code>products.view</code> - عرض المنتجات</li>
                                        <li><code>products.create</code> - إنشاء منتج</li>
                                        <li><code>products.edit</code> - تعديل منتج</li>
                                        <li><code>products.delete</code> - حذف منتج</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
