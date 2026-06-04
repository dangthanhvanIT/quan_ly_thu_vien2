@extends('admin.layouts.main')

@section('content')

    <h1 style="font-size:26px;font-weight:800;margin-bottom:20px;">DANH SÁCH ĐỘC GIẢ</h1>

    @if(session('success'))
        <div style="color:green;background:#d4edda;padding:10px;margin-bottom:15px;border-radius:5px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="color:red;background:#f8d7da;padding:10px;margin-bottom:15px;border-radius:5px;border:1px solid #f5c6cb;">
            <strong>Lỗi:</strong> {{ session('error') }}
        </div>
    @endif

    {{-- Thanh tìm kiếm + lọc trạng thái --}}
    <form method="GET" action="{{ route('admin.readers.index') }}"
          style="display:flex;gap:10px;align-items:center;margin-bottom:16px;flex-wrap:wrap;">

        <div style="position:relative;">
            <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#999;">🔍</span>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Tìm tên, email..."
                   style="padding:9px 12px 9px 34px;border:1.5px solid #ddd;border-radius:8px;font-size:14px;width:260px;">
        </div>

        <select name="status"
                style="padding:9px 14px;border:1.5px solid #ddd;border-radius:8px;font-size:14px;color:#555;">
            <option value="">-- Tất cả trạng thái --</option>
            <option value="active"  {{ request('status')=='active'  ? 'selected' : '' }}>Hoạt động</option>
            <option value="blocked" {{ request('status')=='blocked' ? 'selected' : '' }}>Đã khóa</option>
        </select>

        <button type="submit"
                style="background:#1a7abf;color:#fff;padding:9px 22px;border-radius:8px;border:none;cursor:pointer;font-size:14px;font-weight:600;">
            Tìm kiếm
        </button>

        @if(request('search') || request('status'))
            <a href="{{ route('admin.readers.index') }}"
               style="padding:9px 16px;border-radius:8px;border:1.5px solid #ddd;color:#555;text-decoration:none;font-size:14px;">
                Xóa lọc
            </a>
        @endif
    </form>

    {{-- Nút thêm mới --}}
    <a href="{{ route('admin.readers.create') }}"
       style="background:#d4e157;color:#555;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:700;display:inline-block;margin-bottom:20px;">
        Thêm mới
    </a>

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;">
            <thead>
            <tr style="background:#f8f9fa;height:55px;">
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">STT</th>
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">HỌ TÊN</th>
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">ẢNH</th>
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">LỚP</th>
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">GIỚI TÍNH</th>
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">SĐT</th>
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">EMAIL</th>
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">TRẠNG THÁI</th>
                <th style="padding:10px 14px;font-size:13px;color:#666;text-align:center;">CHỨC NĂNG</th>
            </tr>
            </thead>
            <tbody>
            @forelse($readers as $i => $reader)
                <tr style="border-top:1px solid #eee;height:60px;">

                    {{-- STT --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $readers->firstItem() + $i }}
                    </td>

                    {{-- Họ tên --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $reader->FullName }}
                    </td>

                    {{-- Ảnh --}}
                    <td style="padding:10px 14px;text-align:center;">
                        @php $img = $reader->image ?? null; @endphp
                        @if($img)
                            <img src="{{ asset('storage/'.$img) }}"
                                 style="width:40px;height:40px;border-radius:50%;object-fit:cover;display:block;margin:auto;">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:#c8e6f5;
                                    line-height:40px;text-align:center;font-weight:700;color:#1a7abf;margin:auto;">
                                {{ substr($reader->FullName, 0, 1) }}
                            </div>
                        @endif
                    </td>

                    {{-- Lớp --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $reader->className ?? '-' }}
                    </td>

                    {{-- Giới tính --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $reader->gender ?? '-' }}
                    </td>

                    {{-- SĐT --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $reader->Phone }}
                    </td>

                    {{-- Email --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $reader->Email }}
                    </td>

                    {{-- Trạng thái --}}
                    <td style="padding:10px 14px;text-align:center;">
                        @php $status = $reader->account_status ?? 'active'; @endphp
                        @if($status === 'active')
                            <span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;">
                            Hoạt động
                        </span>
                        @else
                            <span style="background:#f8d7da;color:#721c24;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;">
                            Đã khóa
                        </span>
                        @endif
                    </td>

                    {{-- Chức năng --}}
                    <td style="padding:10px 14px;text-align:center;white-space:nowrap;">
                        <a href="{{ route('admin.readers.show', $reader->ReadID) }}"
                           style="background:#17a2b8;color:#fff;padding:5px 10px;border-radius:6px;text-decoration:none;font-size:12px;font-weight:600;">
                            Xem
                        </a>
                        <a href="{{ route('admin.readers.edit', $reader->ReadID) }}"
                           style="background:#1a7abf;color:#fff;padding:5px 10px;border-radius:6px;text-decoration:none;font-size:12px;font-weight:600;">
                            Sửa
                        </a>
                        <form method="POST" action="{{ route('admin.readers.destroy', $reader->ReadID) }}"
                              style="display:inline;" onsubmit="return confirm('Xóa độc giả này?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    style="background:#e74c3c;color:#fff;padding:5px 10px;border-radius:6px;border:none;cursor:pointer;font-size:12px;font-weight:600;">
                                Xóa
                            </button>
                        </form>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:30px;color:#999;">
                        Không tìm thấy độc giả nào.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $readers->links() }}</div>

@endsection
