@extends('admin.layouts.default')

@section('main')

{{-- Check quyền roles_create --}}
{{-- @if(in_array('roles_create', $role->permissions ?? [])) --}}

    <h1 class="mb-4">Thêm mới nhóm quyền</h1>

    <form action="/{{ $prefixAdmin }}/roles/create" method="POST">
        @csrf

        {{-- Tiêu đề --}}
        <div class="form-group">
            <label for="title">Tiêu đề</label>
            <input
                type="text"
                class="form-control"
                id="title"
                name="title"
                value="{{ old('title') }}"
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
            >{{ old('description') }}</textarea>
        </div>

        <div class="form-group mt-3">
            <button type="submit" class="btn btn-primary">
                Tạo mới
            </button>
        </div>

    </form>

{{-- @endif --}}

@endsection
