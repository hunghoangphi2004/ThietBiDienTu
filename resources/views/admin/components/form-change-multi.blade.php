<form action="{{ $path }}" method="POST" form-change-multi>
    @csrf
    @method('PATCH')
    
    <div class="d-flex align-items-start gap-2">

        {{-- Select hành động --}}
        <div class="form-group">
            <select name="type" class="form-select">
                <option disabled selected>-- Chọn hành động --</option>
                <option value="active">Hoạt động</option>
                <option value="inactive">Dừng hoạt động</option>
                <option value="delete-all">Xóa tất cả</option>
                <option value="change-position">Thay đổi vị trí</option>
            </select>
        </div>

        {{-- Input hidden chứa danh sách ids --}}
        <div class="form-group">
            <input type="text" name="ids" value="" class="form-control d-none">
        </div>

        {{-- Nút submit --}}
        <button type="submit" class="btn btn-primary">
            Áp dụng
        </button>

    </div>
</form>
