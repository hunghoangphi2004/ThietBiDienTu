@extends('admin.layouts.default')

@section('main')

    {{-- @if(in_array('roles_edit', $roleUser->permissions ?? [])) --}}
        <h1 class="mb-4">Chỉnh sửa nhóm quyền</h1>

        <form action="/{{ $prefixAdmin }}/roles/edit/{{ $role->id }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf
        @method('PATCH')

            {{-- Tiêu đề --}}
            <div class="form-group">
                <label for="title">Tiêu đề</label>
                <input 
                    type="text" 
                    class="form-control" 
                    id="title" 
                    name="title"
                    value="{{ $role->title }}"
                    required
                >
            </div>

            {{-- Mô tả --}}
            <div class="form-group">
                <label for="desc">Mô tả</label>
                <textarea 
                    class="form-control" 
                    id="desc" 
                    name="description"
                >{{ $role->description }}</textarea>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    Cập nhật
                </button>
            </div>
        </form>
    {{-- @endif --}}

    <script src="/admin/js/script.js"></script>
@endsection
