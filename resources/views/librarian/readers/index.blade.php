@extends('librarian.layouts.main')
@section('content')

    <div style="margin-bottom:20px;">
        <h1 style="font-size:26px;font-weight:800;">DANH SÁCH ĐỘC GIẢ</h1>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:16px;">
            <strong>Lỗi:</strong> {{ session('error') }}
        </div>
    @endif

    {{-- Thanh tìm kiếm --}}
    <form method="GET" action="{{ route('librarian.readers.index') }}"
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
            <option value="Hoạt động" {{ request('status')=='Hoạt động' ? 'selected' : '' }}>Hoạt động</option>
            <option value="Khóa"      {{ request('status')=='Khóa'      ? 'selected' : '' }}>Khóa</option>
        </select>

        <button type="submit"
                style="background:#1a7abf;color:#fff;padding:9px 22px;border-radius:8px;border:none;cursor:pointer;font-size:14px;font-weight:600;">
            Tìm kiếm
        </button>

        @if(request('search') || request('status'))
            <a href="{{ route('librarian.readers.index') }}"
               style="padding:9px 16px;border-radius:8px;border:1.5px solid #ddd;color:#555;text-decoration:none;font-size:14px;">
                Xóa lọc
            </a>
        @endif
    </form>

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
            @forelse($readers as $i => $r)
                <tr style="border-top:1px solid #eee;height:60px;">

                    {{-- STT --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $readers->firstItem() + $i }}
                    </td>

                    {{-- Họ tên --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $r->FullName }}
                    </td>

                    {{-- Ảnh --}}
                    <td style="padding:10px 14px;text-align:center;">
                        @php $img = $r->image ?? null; @endphp
                        @if($img)
                            <img src="{{ asset('storage/'.$img) }}"
                                 style="width:40px;height:40px;border-radius:50%;object-fit:cover;display:block;margin:auto;">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:#c8e6f5;
                                    line-height:40px;text-align:center;font-weight:700;color:#1a7abf;margin:auto;">
                                {{ substr($r->FullName, 0, 1) }}
                            </div>
                        @endif
                    </td>

                    {{-- Lớp --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $r->className ?? '-' }}
                    </td>

                    {{-- Giới tính --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $r->gender ?? '-' }}
                    </td>

                    {{-- SĐT --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $r->Phone ?? '—' }}
                    </td>

                    {{-- Email --}}
                    <td style="padding:10px 14px;text-align:center;">
                        {{ $r->Email }}
                    </td>

                    {{-- Trạng thái --}}
                    <td style="padding:10px 14px;text-align:center;">
                        @if(($r->Status ?? 'Hoạt động') === 'Hoạt động')
                            <span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;">
                            Hoạt động
                        </span>
                        @else
                            <span style="background:#fdecea;color:#e74c3c;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;">
                            Khóa
                        </span>
                        @endif
                    </td>

                    {{-- Chức năng --}}
                    <td style="padding:10px 14px;text-align:center;white-space:nowrap;">
                        <a href="{{ route('librarian.readers.show', $r->ReadID) }}"
                           style="background:#17a2b8;color:#fff;padding:5px 10px;border-radius:6px;text-decoration:none;font-size:12px;font-weight:600;">
                            Xem
                        </a>
                        <a href="{{ route('librarian.readers.edit', $r->ReadID) }}"
                           style="background:#f0ad4e;color:#fff;padding:5px 10px;border-radius:6px;text-decoration:none;font-size:12px;font-weight:600;">
                            Sửa
                        </a>
                        <form method="POST" action="{{ route('librarian.readers.destroy', $r->ReadID) }}"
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
