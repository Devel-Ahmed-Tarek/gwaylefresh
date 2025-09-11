@extends('admin.layouts.main')

@section('title', 'تعديل أدوار الأدمن')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">تعديل أدوار الأدمن: {{ $admin->name }}</h5>
                                <p class="text-muted mb-0">تحديث أدوار الأدمن</p>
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
                            <h5 class="mb-0">معلومات الأدمن</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>الاسم:</strong> {{ $admin->name }}</p>
                                    <p><strong>البريد الإلكتروني:</strong> {{ $admin->email }}</p>
                                    <p><strong>الهاتف:</strong> {{ $admin->phone ?? 'غير محدد' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>الحالة:</strong>
                                        <span class="badge {{ $admin->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $admin->is_active ? 'نشط' : 'غير نشط' }}
                                        </span>
                                    </p>
                                    <p><strong>الدور الحالي:</strong> {{ $admin->role }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">الأدوار</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.roles-permissions.update-admin', $admin) }}">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    @foreach ($roles as $role)
                                        <div class="col-md-6 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="roles[]"
                                                    value="{{ $role->id }}" id="role_{{ $role->id }}"
                                                    {{ in_array($role->id, $adminRoles) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="role_{{ $role->id }}">
                                                    <strong>{{ $role->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ $role->permissions->count() }} صلاحية
                                                    </small>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> حفظ التغييرات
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

            <!-- الصلاحيات الحالية -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">الصلاحيات الحالية</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @php
                                    $adminPermissions = $admin->getAllPermissions()->groupBy(function ($permission) {
                                        return explode('.', $permission->name)[0];
                                    });
                                @endphp

                                @if ($adminPermissions->count() > 0)
                                    @foreach ($adminPermissions as $group => $groupPermissions)
                                        <div class="col-md-6 mb-3">
                                            <div class="card border">
                                                <div class="card-header bg-light">
                                                    <h6 class="mb-0">{{ ucfirst($group) }}</h6>
                                                </div>
                                                <div class="card-body">
                                                    @foreach ($groupPermissions as $permission)
                                                        <span
                                                            class="badge bg-primary me-1 mb-1">{{ $permission->name }}</span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-12">
                                        <p class="text-muted text-center">لا توجد صلاحيات</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
