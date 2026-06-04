<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa tin tức</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Segoe UI',sans-serif;background:#f0f4f8;color:#1a2b3c;}
        .topbar{background:#0d47a1;color:#fff;padding:14px 28px;display:flex;justify-content:space-between;align-items:center;}
        .topbar h1{font-size:18px;font-weight:700;}
        .topbar a{color:#FFC107;text-decoration:none;font-size:13px;}
        .wrap{max-width:760px;margin:32px auto;padding:0 24px;}
        .card{background:#fff;border-radius:14px;box-shadow:0 4px 24px rgba(21,101,192,.10);padding:32px;}
        .card h2{font-size:18px;font-weight:800;margin-bottom:24px;padding-bottom:12px;border-bottom:2px solid #e3f2fd;color:#1565C0;}
        .form-group{margin-bottom:20px;}
        label{display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#1a2b3c;}
        input[type=text],input[type=file],select,textarea{width:100%;padding:10px 14px;border:1.5px solid #dde3ea;border-radius:8px;font-size:14px;font-family:inherit;outline:none;transition:border .2s;}
        input:focus,select:focus,textarea:focus{border-color:#1976D2;}
        textarea{resize:vertical;min-height:100px;}
        .hint{font-size:11.5px;color:#607d8b;margin-top:4px;}
        .current-img{margin-top:10px;}
        .current-img img{max-width:200px;border-radius:8px;border:2px solid #e3f2fd;}
        .preview-img{margin-top:10px;max-width:200px;border-radius:8px;display:none;}
        .btn-row{display:flex;gap:12px;margin-top:8px;}
        .btn{padding:10px 24px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;border:none;font-family:inherit;text-decoration:none;}
        .btn-primary{background:#1976D2;color:#fff;}
        .btn-primary:hover{background:#1565C0;}
        .btn-secondary{background:#ecf0f1;color:#1a2b3c;}
        .btn-secondary:hover{background:#dde3ea;}
        .error-msg{color:#e53935;font-size:12px;margin-top:4px;}
    </style>
</head>
<body>
<div class="topbar">
    <h1>✏️ Chỉnh sửa tin tức</h1>
    <a href="{{ route('admin.news.index') }}">← Quay lại danh sách</a>
</div>

<div class="wrap">
    <div class="card">
        <h2>📝 Cập nhật thông tin tin tức</h2>

        @if($errors->any())
            <div style="background:#ffebee;border:1px solid #ef9a9a;border-radius:8px;padding:12px 16px;margin-bottom:20px;color:#c62828;font-size:13px;">
                <strong>❌ Vui lòng kiểm tra lại:</strong>
                <ul style="margin-top:6px;padding-left:18px;">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.news.update', $item->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>📌 Tiêu đề *</label>
                <input type="text" name="title" value="{{ old('title', $item->title) }}" placeholder="Nhập tiêu đề tin tức..." required>
                @error('title')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>🏷️ Tag / Danh mục *</label>
                <select name="tag" required>
                    <option value="">-- Chọn danh mục --</option>
                    @foreach(['Thông báo','Sự kiện','Sách mới','Hoạt động','Tin tức'] as $t)
                        <option value="{{ $t }}" {{ old('tag', $item->tag) == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
                @error('tag')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>📄 Tóm tắt *</label>
                <textarea name="summary" placeholder="Nhập tóm tắt nội dung tin tức..." required>{{ old('summary', $item->summary) }}</textarea>
                @error('summary')<div class="error-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>😀 Icon (emoji)</label>
                <input type="text" name="icon" value="{{ old('icon', $item->icon) }}" placeholder="📢" maxlength="10">
                <div class="hint">Nhập 1 emoji đại diện cho tin tức</div>
            </div>

            <div class="form-group">
                <label>🖼️ Ảnh đại diện</label>

                @if($item->image)
                    <div class="current-img">
                        <div class="hint" style="margin-bottom:6px;">Ảnh hiện tại:</div>
                        <img src="{{ asset('storage/'.$item->image) }}" alt="Ảnh hiện tại">
                    </div>
                    <div class="hint" style="margin-top:10px;">Chọn ảnh mới để thay thế (bỏ qua nếu không muốn thay):</div>
                @endif

                <input type="file" name="image" accept="image/*" onchange="previewImage(this)" style="margin-top:8px;">
                <div class="hint">Định dạng: jpg, jpeg, png, webp. Tối đa 2MB.</div>
                <img id="preview" class="preview-img" alt="Preview mới">
            </div>

            <div class="btn-row">
                <button type="submit" class="btn btn-primary">💾 Cập nhật</button>
                <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('preview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>
