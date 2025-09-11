@extends('admin.layouts.main')

@section('title', 'إنشاء دور جديد')

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            <!-- Breadcrumb + Header -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="page-header-title">
                                <h5 class="m-b-10">إنشاء دور جديد</h5>
                                <p class="text-muted mb-0">إنشاء دور جديد مع صلاحيات محددة</p>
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
                            <h5 class="mb-0">بيانات الدور</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.roles-permissions.store-role') }}">
                                @csrf

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">اسم الدور</label>
                                            <input type="text" class="form-control" id="name" name="name"
                                                value="{{ old('name') }}" required>
                                            @error('name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12">
                                        <h6 class="mb-3">الصلاحيات</h6>
                                    </div>
                                </div>

                                <div class="row">
                                    @foreach ($permissions->groupBy(function ($permission) {
            return explode('.', $permission->name)[0];
        }) as $group => $groupPermissions)
                                        <div class="col-md-6 mb-4">
                                            <div class="card border">
                                                <div class="card-header bg-light">
                                                    <div class="form-check">
                                                        <input class="form-check-input group-checkbox" type="checkbox"
                                                            id="group_{{ $group }}" data-group="{{ $group }}">
                                                        <label class="form-check-label" for="group_{{ $group }}">
                                                            <strong>{{ ucfirst($group) }}</strong>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    @foreach ($groupPermissions as $permission)
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input permission-checkbox"
                                                                type="checkbox" name="permissions[]"
                                                                value="{{ $permission->id }}"
                                                                id="permission_{{ $permission->id }}"
                                                                data-group="{{ $group }}">
                                                            <label class="form-check-label"
                                                                for="permission_{{ $permission->id }}">
                                                                {{ $permission->name }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> إنشاء الدور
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
        </div>
    </section>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // تحديث حالة الـ group checkbox عند تغيير الصلاحيات
                $('.permission-checkbox').change(function() {
                    const group = $(this).data('group');
                    const groupCheckbox = $('#group_' + group);
                    const groupPermissions = $('.permission-checkbox[data-group="' + group + '"]');
                    const checkedPermissions = groupPermissions.filter(':checked');

                    if (checkedPermissions.length === groupPermissions.length) {
                        groupCheckbox.prop('checked', true).prop('indeterminate', false);
                    } else if (checkedPermissions.length > 0) {
                        groupCheckbox.prop('checked', false).prop('indeterminate', true);
                    } else {
                        groupCheckbox.prop('checked', false).prop('indeterminate', false);
                    }
                });

                // تحديث جميع صلاحيات المجموعة عند تغيير الـ group checkbox
                $('.group-checkbox').change(function() {
                    const group = $(this).data('group');
                    const groupPermissions = $('.permission-checkbox[data-group="' + group + '"]');
                    groupPermissions.prop('checked', $(this).is(':checked'));
                });
            });
        </script>
    @endpush
@endsection
