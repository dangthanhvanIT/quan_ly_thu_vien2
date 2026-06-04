@extends('admin.layouts.main')
@section('content')

    <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
        <a href="{{ route('admin.books.index') }}"
           style="background:#6c757d;color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:14px;">
            ← Quay về
        </a>
        <h1 style="font-size:24px;font-weight:800;">CHI TIẾT SÁCH</h1>
    </div>

    {{-- Thông tin sách --}}
    <div style="background:#fff;border-radius:16px;padding:24px;margin-bottom:24px;display:flex;gap:24px;">
        @if($book->image)
            <img src="{{ asset('storage/'.$book->image) }}"
                 style="width:100px;height:130px;object-fit:cover;border-radius:8px;">
        @else
            <div style="width:100px;height:130px;background:#c8e6f5;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:40px;">📖</div>
        @endif
        <div>
            <h2 style="font-size:20px;font-weight:800;margin-bottom:8px;">{{ $book->Title }}</h2>
            <p style="color:#666;margin-bottom:4px;">Tác giả: <strong>{{ $book->Author }}</strong></p>
            <p style="color:#666;margin-bottom:4px;">Nhà xuất bản: <strong>{{ $book->PublisherName }}</strong></p>
            <p style="color:#666;margin-bottom:4px;">Thể loại: <strong>{{ $book->CatName }}</strong></p>
            <p style="color:#666;margin-bottom:4px;">Năm xuất bản: <strong>{{ $book->publishYear }}</strong></p>
            <div style="display:flex;gap:12px;margin-top:12px;">
            <span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:20px;font-size:13px;">
                Tổng: {{ $book->QuantityTotal }} cuốn
            </span>
                <span style="background:#cce5ff;color:#004085;padding:4px 12px;border-radius:20px;font-size:13px;">
                Còn: {{ $book->QuantityAvailable }} cuốn
            </span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form thêm bản sao --}}
    <div style="background:#fff;border-radius:16px;padding:24px;margin-bottom:24px;">
        <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;">➕ Thêm bản sao mới</h3>
        <form method="POST" action="{{ route('admin.books.storeCopy', $book->Book_ID) }}"
              style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            @csrf
            <div>
                <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Mã bản sao</label>
                <input type="text" name="CopyCode" placeholder="VD: PHP-001"
                       value="{{ old('CopyCode') }}"
                       style="padding:10px 14px;border:1.5px solid #ddd;border-radius:8px;font-size:14px;width:180px;">
                @error('CopyCode')<small style="color:#e74c3c;display:block;">{{ $message }}</small>@enderror
            </div>
            <div>
                <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Tình trạng</label>
                <select name="book_condition"
                        style="padding:10px 14px;border:1.5px solid #ddd;border-radius:8px;font-size:14px;">
                    <option value="Tốt">Tốt</option>
                    <option value="Khá">Khá</option>
                    <option value="Trung bình">Trung bình</option>
                </select>
            </div>
            <button type="submit"
                    style="background:#1a7abf;color:#fff;padding:10px 24px;border-radius:8px;border:none;cursor:pointer;font-weight:700;">
                Thêm
            </button>
        </form>
    </div>

    {{-- Danh sách bản sao --}}
    <div style="background:#fff;border-radius:16px;padding:24px;">
        <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;">📋 Danh sách bản sao ({{ count($copies) }} cuốn)</h3>

        @if(count($copies) == 0)
            <p style="color:#999;text-align:center;padding:20px;">Chưa có bản sao nào. Thêm bản sao ở trên!</p>
        @else
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                <tr style="background:#f8f9fa;">
                    <th style="padding:12px;text-align:left;font-size:13px;color:#666;">MÃ BẢN SAO</th>
                    <th style="padding:12px;text-align:center;font-size:13px;color:#666;">TÌNH TRẠNG</th>
                    <th style="padding:12px;text-align:center;font-size:13px;color:#666;">TRẠNG THÁI</th>
                    <th style="padding:12px;text-align:center;font-size:13px;color:#666;">CHỨC NĂNG</th>
                </tr>
                </thead>
                <tbody>
                @foreach($copies as $copy)
                    <tr style="border-top:1px solid #eee;" id="row-{{ $copy->CopyID }}">
                        <td style="padding:12px;font-weight:600;">{{ $copy->CopyCode }}</td>
                        <td style="padding:12px;text-align:center;">{{ $copy->book_condition }}</td>
                        <td style="padding:12px;text-align:center;">
                            @if($copy->Status == 'Còn sách')
                                <span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:20px;font-size:13px;">Còn sách</span>
                            @elseif($copy->Status == 'Đang mượn')
                                <span style="background:#cce5ff;color:#004085;padding:4px 12px;border-radius:20px;font-size:13px;">Đang mượn</span>
                            @else
                                <span style="background:#f8d7da;color:#721c24;padding:4px 12px;border-radius:20px;font-size:13px;">Hư hỏng</span>
                            @endif
                        </td>
                        <td style="padding:12px;text-align:center;">
                            {{-- Nút sửa inline --}}
                            <button onclick="toggleEdit({{ $copy->CopyID }})"
                                    style="background:#f59e0b;color:#fff;padding:5px 10px;border-radius:6px;border:none;cursor:pointer;font-size:13px;margin-right:4px;">
                                ✏️ Sửa
                            </button>
                            <form method="POST" action="{{ route('admin.books.destroyCopy', $copy->CopyID) }}"
                                  style="display:inline;" onsubmit="return confirm('Xóa bản sao này?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        style="background:#e74c3c;color:#fff;padding:5px 10px;border-radius:6px;border:none;cursor:pointer;font-size:13px;">
                                    🗑️ Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    {{-- Form sửa inline --}}
                    <tr id="edit-{{ $copy->CopyID }}" style="display:none;background:#f0f8ff;">
                        <td colspan="4" style="padding:12px;">
                            <form method="POST" action="{{ route('admin.books.updateCopy', $copy->CopyID) }}"
                                  style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                                @csrf @method('PUT')
                                <div>
                                    <label style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Tình trạng</label>
                                    <select name="book_condition"
                                            style="padding:8px 12px;border:1.5px solid #ddd;border-radius:8px;font-size:14px;">
                                        <option value="Tốt" {{ $copy->book_condition == 'Tốt' ? 'selected' : '' }}>Tốt</option>
                                        <option value="Khá" {{ $copy->book_condition == 'Khá' ? 'selected' : '' }}>Khá</option>
                                        <option value="Trung bình" {{ $copy->book_condition == 'Trung bình' ? 'selected' : '' }}>Trung bình</option>
                                        <option value="Hư hỏng" {{ $copy->book_condition == 'Hư hỏng' ? 'selected' : '' }}>Hư hỏng</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="font-size:13px;font-weight:600;display:block;margin-bottom:4px;">Trạng thái</label>
                                    <select name="Status"
                                            style="padding:8px 12px;border:1.5px solid #ddd;border-radius:8px;font-size:14px;">
                                        <option value="Còn sách" {{ $copy->Status == 'Còn sách' ? 'selected' : '' }}>Còn sách</option>
                                        <option value="Đang mượn" {{ $copy->Status == 'Đang mượn' ? 'selected' : '' }}>Đang mượn</option>
                                        <option value="Hư hỏng" {{ $copy->Status == 'Hư hỏng' ? 'selected' : '' }}>Hư hỏng</option>
                                    </select>
                                </div>
                                <button type="submit"
                                        style="background:#1a7abf;color:#fff;padding:8px 20px;border-radius:8px;border:none;cursor:pointer;font-weight:700;">
                                    Lưu
                                </button>
                                <button type="button" onclick="toggleEdit({{ $copy->CopyID }})"
                                        style="background:#6c757d;color:#fff;padding:8px 20px;border-radius:8px;border:none;cursor:pointer;">
                                    Hủy
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <script>
        function toggleEdit(id) {
            const editRow = document.getElementById('edit-' + id);
            editRow.style.display = editRow.style.display === 'none' ? 'table-row' : 'none';
        }
    </script>

@endsection
