@extends('admin.layouts.main')

@section('content')
    <h1 style="font-size:26px; font-weight:800; margin-bottom:20px;">THÊM TIN TỨC MỚI</h1>

    <div style="background:#fff; border-radius:12px; padding:28px; max-width:800px;">
        <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:700; margin-bottom:6px; font-size:13px; color:#666; text-transform:uppercase;">Icon (emoji)</label>
                <input type="text" name="icon" value="{{ old('icon', '📢') }}"
                       style="width:100px; padding:10px 14px; border:2px solid #dde; border-radius:8px; font-size:20px;">
                <small style="color:#999; margin-left:10px;">Ví dụ: 📢 📖 🎉 💻 🏆</small>
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:700; margin-bottom:6px; font-size:13px; color:#666; text-transform:uppercase;">Tiêu đề *</label>
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Nhập tiêu đề tin tức..."
                       style="width:100%; padding:10px 14px; border:2px solid #dde; border-radius:8px; font-size:14px; font-family:inherit;">
                @error('title')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:700; margin-bottom:6px; font-size:13px; color:#666; text-transform:uppercase;">Nhãn *</label>
                <select name="tag" style="width:100%; padding:10px 14px; border:2px solid #dde; border-radius:8px; font-size:14px; font-family:inherit;">
                    <option value="Thông báo"  {{ old('tag')=='Thông báo'  ? 'selected':'' }}>📢 Thông báo</option>
                    <option value="Sự kiện"    {{ old('tag')=='Sự kiện'    ? 'selected':'' }}>🎯 Sự kiện</option>
                    <option value="Sách mới"   {{ old('tag')=='Sách mới'   ? 'selected':'' }}>📗 Sách mới</option>
                    <option value="Hoạt động"  {{ old('tag')=='Hoạt động'  ? 'selected':'' }}>🎓 Hoạt động</option>
                    <option value="Công nghệ"  {{ old('tag')=='Công nghệ'  ? 'selected':'' }}>💻 Công nghệ</option>
                    <option value="Tin tức"    {{ old('tag')=='Tin tức'    ? 'selected':'' }}>📰 Tin tức</option>
                </select>
                @error('tag')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:700; margin-bottom:6px; font-size:13px; color:#666; text-transform:uppercase;">Tóm tắt *</label>
                <textarea name="summary" rows="3" placeholder="Tóm tắt nội dung tin..."
                          style="width:100%; padding:10px 14px; border:2px solid #dde; border-radius:8px; font-size:14px; font-family:inherit; resize:vertical;">{{ old('summary') }}</textarea>
                @error('summary')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; font-weight:700; margin-bottom:6px; font-size:13px; color:#666; text-transform:uppercase;">Ảnh đại diện</label>
                <input type="file" name="image" accept="image/*" onchange="previewImg(this)"
                       style="padding:6px 0; font-size:13px;">
                <small style="color:#999; display:block; margin-top:4px;">Định dạng: jpg, jpeg, png, webp. Tối đa 2MB.</small>
                @error('image')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
                <img id="preview" src="" alt=""
                     style="display:none; margin-top:10px; max-width:200px; border-radius:8px; border:2px solid #dde;">
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit"
                        style="background:#1a7abf; color:#fff; padding:11px 24px;
                               border-radius:8px; border:none; font-size:14px;
                               font-weight:700; cursor:pointer; font-family:inherit;">
                    💾 Lưu tin tức
                </button>
                <a href="{{ route('admin.news.index') }}"
                   style="background:#eee; color:#555; padding:11px 24px;
                          border-radius:8px; text-decoration:none; font-size:14px; font-weight:700;">
                    ✖ Hủy
                </a>
            </div>
        </form>
    </div>

    <script>
        function previewImg(input) {
            const preview = document.getElementById('preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
