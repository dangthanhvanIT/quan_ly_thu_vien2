@extends('librarian.layouts.main')
@section('content')

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
        <a href="{{ route('librarian.books.index') }}"
           style="background:#eee;color:#444;padding:8px 14px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:600;">
            ← Quay lại danh sách
        </a>
        <h1 style="font-size:24px;font-weight:800;margin:0;text-transform:uppercase;color:#333;">CHI TIẾT SÁCH</h1>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:16px;font-weight:600;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="background:#fdecea;color:#e74c3c;padding:12px;border-radius:8px;margin-bottom:16px;font-weight:600;">{{ session('error') }}</div>
    @endif

    {{-- Khung thông tin tổng quan --}}
    <div style="background:#fff;border-radius:12px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,.06);margin-bottom:24px;display:flex;gap:24px;align-items:flex-start;">
        <div style="width:130px;flex-shrink:0;background:#f9f9f9;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.1);text-align:center;">
            @if(!empty($book->image))
                <img src="{{ asset('storage/' . $book->image) }}" alt="Bìa sách" style="width:100%;display:block;object-fit:cover;">
            @else
                <div style="padding:40px 10px;color:#ccc;font-size:12px;font-weight:600;">Chưa có ảnh</div>
            @endif
        </div>

        <div style="flex:1;">
            <h2 style="font-size:20px;font-weight:800;margin:0 0 12px 0;color:#111;">{{ $book->Title }}</h2>
            <div style="font-size:14px;color:#555;margin-bottom:6px;"><strong>Tác giả:</strong> {{ $book->Author }}</div>
            <div style="font-size:14px;color:#555;margin-bottom:6px;"><strong>Nhà xuất bản:</strong> {{ $book->pub_name ?? '—' }}</div>
            <div style="font-size:14px;color:#555;margin-bottom:6px;"><strong>Thể loại:</strong> {{ $book->cat_name ?? '—' }}</div>
            <div style="font-size:14px;color:#555;margin-bottom:12px;"><strong>Năm xuất bản:</strong> {{ $book->publishYear ?? $book->PublishYear ?? '—' }}</div>

            <div style="display:flex;gap:10px;">
                <span style="background:#e8f4fd;color:#1a7abf;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;">
                    Tổng số lượng: {{ $book->QuantityTotal ?? $book->Quantity ?? 0 }} cuốn
                </span>
                <span style="background:#eafaf1;color:#27ae60;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;">
                    Khả dụng: {{ $book->QuantityAvailable ?? 0 }} cuốn
                </span>
            </div>
        </div>
    </div>

    {{-- Form thêm bản sao mới trực tiếp --}}
    <div style="background:#fff;border-radius:12px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,.06);margin-bottom:24px;">
        <h3 style="font-size:15px;font-weight:800;color:#1a7abf;margin:0 0 16px 0;">➕ Thêm bản sao mới</h3>
        <form method="POST" action="{{ route('librarian.books.addCopy', $book->Book_ID) }}" style="display:flex;align-items:flex-end;gap:16px;flex-wrap:wrap;">
            @csrf
            <div style="flex:1;min-width:200px;">
                <label style="display:block;font-size:12px;font-weight:700;color:#666;margin-bottom:6px;">Mã bản sao sách</label>
                <input type="text" name="CopyCode" placeholder="Ví dụ: PHP-015" required
                       style="width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
            </div>
            <div style="width:180px;">
                <label style="display:block;font-size:12px;font-weight:700;color:#666;margin-bottom:6px;">Tình trạng sách</label>
                <select name="book_condition" style="width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:8px;font-size:14px;outline:none;background:#fff;box-sizing:border-box;">
                    <option value="Tốt">Tốt</option>
                    <option value="Hư hỏng nhẹ">Hư hỏng nhẹ</option>
                    <option value="Hư hỏng nặng">Hư hỏng nặng</option>
                </select>
            </div>
            <button type="submit" style="background:#1a7abf;color:#fff;padding:11px 24px;border:none;border-radius:8px;font-weight:700;cursor:pointer;font-size:14px;">
                Thêm bản sao
            </button>
        </form>
    </div>

    {{-- Bảng hiển thị danh sách bản sao --}}
    <div style="background:#fff;border-radius:12px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
        <h3 style="font-size:15px;font-weight:800;color:#333;margin:0 0 16px 0;">📋 Danh sách bản sao hiện tại</h3>
        @if($copies->isEmpty())
            <p style="color:#999;text-align:center;padding:20px 0;margin:0;">Chưa có bản sao nào được thêm cho cuốn sách này.</p>
        @else
            <table style="width:100%;border-collapse:collapse;text-align:left;">
                <thead>
                <tr style="background:#f8f9fa;border-bottom:1px solid #eee;">
                    <th style="padding:12px;font-size:12px;color:#666;font-weight:700;">MÃ BẢN SAO</th>
                    <th style="padding:12px;font-size:12px;color:#666;font-weight:700;">TÌNH TRẠNG</th>
                    <th style="padding:12px;font-size:12px;color:#666;font-weight:700;text-align:center;">TRẠNG THÁI</th>
                    <th style="padding:12px;font-size:12px;color:#666;font-weight:700;text-align:center;width:140px;">CHỨC NĂNG</th>
                </tr>
                </thead>
                <tbody>
                @foreach($copies as $copy)
                    @php
                        $copyArray = (array)$copy;
                        $cId = $copyArray['CopyID'] ?? $copyArray['id'] ?? 0;
                        $cCondition = $copyArray['book_condition'] ?? $copyArray['Condition'] ?? 'Tốt';
                        $cStatus = $copyArray['Status'] ?? $copyArray['status'] ?? 'Còn sách';
                    @endphp
                    <tr style="border-bottom:1px solid #f9f9f9;">
                        <td style="padding:12px;font-weight:700;color:#222;">{{ $copyArray['CopyCode'] ?? '—' }}</td>
                        <td style="padding:12px;color:#555;font-size:13px;">{{ $cCondition }}</td>
                        <td style="padding:12px;text-align:center;">
                            @if($cStatus == 'Đang mượn')
                                <span style="background:#cce5ff;color:#004085;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">Đang mượn</span>
                            @elseif($cStatus == 'Còn sách' || $cStatus == 'Khả dụng')
                                <span style="background:#d4edda;color:#155724;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">Còn sách</span>
                            @elseif($cStatus == 'Chờ duyệt')
                                <span style="background:#fff3cd;color:#856404;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">Chờ duyệt</span>
                            @else
                                <span style="background:#fdecea;color:#e74c3c;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;">{{ $cStatus }}</span>
                            @endif
                        </td>
                        <td style="padding:12px;text-align:center;">
                            {{-- Nút sửa kích hoạt hàm JavaScript điền dữ liệu --}}
                            <button type="button" onclick="openEditModal('{{ $cId }}', '{{ $cCondition }}', '{{ $cStatus }}', '{{ $copyArray['CopyCode'] ?? '' }}')"
                                    style="background:#f39c12;color:#fff;border:none;padding:5px 10px;border-radius:4px;font-size:11px;font-weight:700;cursor:pointer;margin-right:4px;">
                                📝 Sửa
                            </button>

                            {{-- Nút xóa gửi form ẩn --}}
                            <form method="POST" action="{{ route('librarian.books.destroyCopy', $cId) }}" style="display:inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bản sao này không?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:#e74c3c;color:#fff;border:none;padding:5px 10px;border-radius:4px;font-size:11px;font-weight:700;cursor:pointer;">
                                    🗑️ Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- KHU VỰC CỬA SỔ MODAL ĐỂ CẬP NHẬT BẢN SAO --}}
    <div id="editCopyModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;z-index:9999;">
        <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:400px;box-shadow:0 4px 20px rgba(0,0,0,0.15);">
            <h3 style="margin-top:0;font-size:16px;font-weight:800;color:#333;margin-bottom:16px;">Cập nhật bản sao: <span id="modalCopyCode" style="color:#1a7abf;"></span></h3>

            <form id="editCopyForm" method="POST" action="">
                @csrf
                @method('PUT')

                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:12px;font-weight:700;color:#666;margin-bottom:6px;">Tình trạng sách</label>
                    <select name="book_condition" id="modalCondition" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-size:14px;">
                        <option value="Tốt">Tốt</option>
                        <option value="Hư hỏng nhẹ">Hư hỏng nhẹ</option>
                        <option value="Hư hỏng nặng">Hư hỏng nặng</option>
                    </select>
                </div>

                <div style="margin-bottom:20px;">
                    <label style="display:block;font-size:12px;font-weight:700;color:#666;margin-bottom:6px;">Trạng thái kho</label>
                    <select name="Status" id="modalStatus" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;font-size:14px;">
                        <option value="Còn sách">Còn sách</option>
                        <option value="Đang mượn">Đang mượn</option>
                        <option value="Chờ duyệt">Chờ duyệt</option>
                        <option value="Mất sách">Mất sách</option>
                    </select>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;">
                    <button type="button" onclick="closeEditModal()" style="background:#eee;color:#333;border:none;padding:8px 16px;border-radius:6px;cursor:pointer;font-weight:600;font-size:13px;">Hủy bỏ</button>
                    <button type="submit" style="background:#1a7abf;color:#fff;border:none;padding:8px 16px;border-radius:6px;cursor:pointer;font-weight:700;font-size:13px;">Lưu cập nhật</button>
                </div>
            </form>
        </div>
    </div>

    {{-- JAVASCRIPT ĐIỀU KHIỂN ĐÓNG MỞ MODAL ĐỘNG --}}
    <script>
        function openEditModal(id, condition, status, code) {
            document.getElementById('modalCopyCode').innerText = code;
            document.getElementById('modalCondition').value = condition;
            document.getElementById('modalStatus').value = status;

            // Tạo đường dẫn action động tương ứng với ID bản sao cần chỉnh sửa
            let baseRoute = "{{ route('librarian.books.updateCopy', ':id') }}";
            document.getElementById('editCopyForm').action = baseRoute.replace(':id', id);

            // Hiển thị khung chỉnh sửa lên màn hình
            document.getElementById('editCopyModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editCopyModal').style.display = 'none';
        }
    </script>

@endsection
