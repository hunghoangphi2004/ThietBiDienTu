<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $records = Role::where('deleted', false)->get();

        return view('admin.pages.roles.index', [
            'title' => 'Nhóm quyền',
            'records' => $records
        ]);
    }

    public function create()
    {
        return view('admin.pages.roles.create');
    }

    public function createPost(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
        ]);

        Role::create([
            'title' => $request->title,
            'description' => $request->description,
            'permissions' => [],
            'deleted' => false,
        ]);

        $prefixAdmin = config('system.prefix');
        return redirect()->to("/{$prefixAdmin}/roles")
            ->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit($id)
    {
        try {
            $role = Role::where('deleted', false)
                ->where('id', $id)
                ->firstOrFail();

            return view('admin.pages.roles.edit', [
                'title' => 'Chỉnh sửa nhóm quyền',
                'role' => $role
            ]);
        } catch (\Exception $e) {
            return redirect('/admin/roles');
        }
    }
    public function editPatch(Request $request, string $id)
    {
        $role = Role::where('id', $id)
            ->where('deleted', false)
            ->firstOrFail();

        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'nullable|array'
        ]);

        $role->title       = $request->title;
        $role->description = $request->description;
        $role->save();

        $prefixAdmin = config('system.prefix');

        return redirect()->to("/{$prefixAdmin}/roles")
            ->with('success', 'Cập nhật nhóm quyền thành công!');
    }

    public function delete(string $id)
    {
        $role = Role::where('id', $id)->where('deleted', false)->firstOrFail();
        $role->deleted = true;
        $role->save();
        return redirect()->back()->with('success', 'Xóa quyền thành công!');
    }

    /**
     * [GET] /admin/roles/permissions
     */
    public function permissions(Request $request)
    {
        $records = Role::where('deleted', false)->get();

        return view('admin.pages.roles.permissions', [
            'title' => 'Phân quyền',
            'records' => $records
        ]);
    }

    /**
     * [PATCH] /admin/roles/permissions
     */
    public function permissionsPatch(Request $request)
    {
        $request->validate([
            'permissions' => 'required|string'
        ]);

        $permissions = json_decode($request->permissions, true);

        foreach ($permissions as $item) {
            Role::where('id', $item['id'])->update([
                'permissions' => $item['permissions']
            ]);
        }

        return redirect()->back()
            ->with('success', 'Cập nhật phân quyền thành công!');
    }
}
