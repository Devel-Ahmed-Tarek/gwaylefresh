<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    /**
     * عرض صفحة إدارة الأدوار والصلاحيات
     */
    public function index()
    {
        $roles       = Role::where('guard_name', 'admin')->with('permissions')->get();
        $permissions = Permission::where('guard_name', 'admin')->get();
        $admins      = Admin::with('roles')->get();

        return view('admin.roles-permissions.index', compact('roles', 'permissions', 'admins'));
    }

    /**
     * عرض صفحة تعديل دور معين
     */
    public function editRole(Role $role)
    {
        $permissions     = Permission::where('guard_name', 'admin')->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        return view('admin.roles-permissions.edit-role', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * تحديث صلاحيات دور معين
     */
    public function updateRole(Request $request, Role $role)
    {
        $request->validate([
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $permissionIds = $request->permissions ?? [];
        $permissions   = Permission::whereIn('id', $permissionIds)->get();

        $role->syncPermissions($permissions);

        return redirect()->route('admin.roles-permissions.index')
            ->with('success', 'تم تحديث صلاحيات الدور بنجاح');
    }

    /**
     * عرض صفحة تعديل صلاحيات أدمن معين
     */
    public function editAdmin(Admin $admin)
    {
        $roles      = Role::where('guard_name', 'admin')->get();
        $adminRoles = $admin->roles->pluck('id')->toArray();

        return view('admin.roles-permissions.edit-admin', compact('admin', 'roles', 'adminRoles'));
    }

    /**
     * تحديث أدوار أدمن معين
     */
    public function updateAdmin(Request $request, Admin $admin)
    {
        $request->validate([
            'roles'   => 'array',
            'roles.*' => 'exists:roles,id',
        ]);

        $roleIds = $request->roles ?? [];
        $roles   = Role::whereIn('id', $roleIds)->get();

        $admin->syncRoles($roles);

        return redirect()->route('admin.roles-permissions.index')
            ->with('success', 'تم تحديث أدوار الأدمن بنجاح');
    }

    /**
     * إنشاء دور جديد
     */
    public function createRole()
    {
        $permissions = Permission::where('guard_name', 'admin')->get();
        return view('admin.roles-permissions.create-role', compact('permissions'));
    }

    /**
     * حفظ دور جديد
     */
    public function storeRole(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|unique:roles,name',
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name'       => $request->name,
            'guard_name' => 'admin',
        ]);

        if ($request->permissions) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
        }

        return redirect()->route('admin.roles-permissions.index')
            ->with('success', 'تم إنشاء الدور بنجاح');
    }

    /**
     * إنشاء صلاحية جديدة
     */
    public function createPermission()
    {
        return view('admin.roles-permissions.create-permission');
    }

    /**
     * حفظ صلاحية جديدة
     */
    public function storePermission(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name',
        ]);

        Permission::create([
            'name'       => $request->name,
            'guard_name' => 'admin',
        ]);

        return redirect()->route('admin.roles-permissions.index')
            ->with('success', 'تم إنشاء الصلاحية بنجاح');
    }

    /**
     * حذف دور
     */
    public function destroyRole(Role $role)
    {
        $role->delete();

        return redirect()->route('admin.roles-permissions.index')
            ->with('success', 'تم حذف الدور بنجاح');
    }

    /**
     * حذف صلاحية
     */
    public function destroyPermission(Permission $permission)
    {
        $permission->delete();

        return redirect()->route('admin.roles-permissions.index')
            ->with('success', 'تم حذف الصلاحية بنجاح');
    }
}
