@extends('admin.layouts.main')

@section('title', 'إدارة الأدوار والصلاحيات')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">إدارة الأدوار والصلاحيات</h5>
                                <p class="text-muted mb-0">إدارة أدوار وصلاحيات الأدمن</p>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.roles-permissions.create-role') }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i> إنشاء دور جديد
                            </a>
                            <a href="{{ route('admin.roles-permissions.create-permission') }}" class="btn btn-success">
                                <i class="ti ti-shield"></i> إنشاء صلاحية جديدة
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الأدوار -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">الأدوار</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>اسم الدور</th>
                                            <th>الصلاحيات</th>
                                            <th>عدد الأدمن</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($roles as $role)
                                            <tr>
                                                <td>
                                                    <strong>{{ $role->name }}</strong>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach ($role->permissions as $permission)
                                                            <span class="badge bg-primary">{{ $permission->name }}</span>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-info">{{ $admins->where('roles.0.id', $role->id)->count() }}</span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('admin.roles-permissions.edit-role', $role) }}"
                                                            class="btn btn-sm btn-warning" title="تعديل">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        @if ($role->name !== 'super_admin')
                                                            <form method="POST"
                                                                action="{{ route('admin.roles-permissions.destroy-role', $role) }}"
                                                                style="display: inline;"
                                                                onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    title="حذف">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">لا توجد أدوار</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الأدمن -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">الأدمن</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>الاسم</th>
                                            <th>البريد الإلكتروني</th>
                                            <th>الأدوار</th>
                                            <th>الحالة</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($admins as $admin)
                                            <tr>
                                                <td>
                                                    <strong>{{ $admin->name }}</strong>
                                                </td>
                                                <td>{{ $admin->email }}</td>
                                                <td>
                                                    <div class="d-flex flex-wrap gap-1">
                                                        @foreach ($admin->roles as $role)
                                                            <span class="badge bg-secondary">{{ $role->name }}</span>
                                                        @endforeach
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge {{ $admin->is_active ? 'bg-success' : 'bg-danger' }}">
                                                        {{ $admin->is_active ? 'نشط' : 'غير نشط' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.roles-permissions.edit-admin', $admin) }}"
                                                        class="btn btn-sm btn-warning" title="تعديل الأدوار">
                                                        <i class="fas fa-user-cog"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">لا يوجد أدمن</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الصلاحيات -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">الصلاحيات</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach ($permissions->groupBy(function ($permission) {
            return explode('.', $permission->name)[0];
        }) as $group => $groupPermissions)
                                    <div class="col-md-6 mb-3">
                                        <div class="card border">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0">{{ ucfirst($group) }}</h6>
                                            </div>
                                            <div class="card-body">
                                                @foreach ($groupPermissions as $permission)
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span>{{ $permission->name }}</span>
                                                        <form method="POST"
                                                            action="{{ route('admin.roles-permissions.destroy-permission', $permission) }}"
                                                            style="display: inline;"
                                                            onsubmit="return confirm('هل أنت متأكد من حذف هذه الصلاحية؟')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                                title="حذف">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
