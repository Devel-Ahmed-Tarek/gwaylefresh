@extends('admin.layouts.main')

@section('title', 'اختبار الصلاحيات')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">اختبار الصلاحيات</h5>
                                <p class="text-muted mb-0">فحص صلاحيات الأدمن الحالي</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>معلومات الأدمن</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>الاسم:</strong> {{ auth('admin')->user()->name }}</p>
                            <p><strong>البريد الإلكتروني:</strong> {{ auth('admin')->user()->email }}</p>
                            <p><strong>الدور:</strong> {{ auth('admin')->user()->role }}</p>
                            <p><strong>الأدوار من Spatie:</strong>
                                {{ auth('admin')->user()->getRoleNames()->implode(', ') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>اختبار الصلاحيات</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>صلاحيات الطلبات:</h6>
                                    <ul>
                                        <li>orders.view: {{ auth('admin')->user()->can('orders.view') ? '✅' : '❌' }}</li>
                                        <li>orders.create: {{ auth('admin')->user()->can('orders.create') ? '✅' : '❌' }}
                                        </li>
                                        <li>orders.edit: {{ auth('admin')->user()->can('orders.edit') ? '✅' : '❌' }}</li>
                                        <li>orders.update_status:
                                            {{ auth('admin')->user()->can('orders.update_status') ? '✅' : '❌' }}</li>
                                        <li>orders.update_type:
                                            {{ auth('admin')->user()->can('orders.update_type') ? '✅' : '❌' }}</li>
                                        <li>orders.print: {{ auth('admin')->user()->can('orders.print') ? '✅' : '❌' }}</li>
                                        <li>orders.statistics:
                                            {{ auth('admin')->user()->can('orders.statistics') ? '✅' : '❌' }}</li>
                                        <li>orders.quick_create:
                                            {{ auth('admin')->user()->can('orders.quick_create') ? '✅' : '❌' }}</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>صلاحيات المنتجات:</h6>
                                    <ul>
                                        <li>products.view: {{ auth('admin')->user()->can('products.view') ? '✅' : '❌' }}
                                        </li>
                                        <li>products.create:
                                            {{ auth('admin')->user()->can('products.create') ? '✅' : '❌' }}</li>
                                        <li>products.edit: {{ auth('admin')->user()->can('products.edit') ? '✅' : '❌' }}
                                        </li>
                                        <li>products.delete:
                                            {{ auth('admin')->user()->can('products.delete') ? '✅' : '❌' }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>اختبار الأزرار</h5>
                        </div>
                        <div class="card-body">
                            @if (auth('admin')->user()->can('orders.create'))
                                <a href="{{ route('admin.orders.create') }}" class="btn btn-primary me-2">إنشاء طلب
                                    جديد</a>
                            @endif
                            @if (auth('admin')->user()->can('orders.quick_create'))
                                <a href="{{ route('admin.orders.quick-create') }}" class="btn btn-success me-2">إضافة طلب
                                    سريع</a>
                            @endif
                            @if (auth('admin')->user()->can('orders.statistics'))
                                <a href="{{ route('admin.orders.statistics') }}" class="btn btn-info me-2">الإحصائيات</a>
                            @endif
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">العودة للطلبات</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
