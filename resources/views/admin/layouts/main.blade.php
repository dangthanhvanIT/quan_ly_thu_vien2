<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thư viện Tạ Quang Bửu</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #c8e6f5;
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #fff;
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            position: fixed;
            top: 0; left: 0;
            box-shadow: 2px 0 8px rgba(0,0,0,0.06);
        }

        .sidebar-logo {
            text-align: center;
            padding: 10px 20px 20px;
        }

        .sidebar-logo img {
            width: 60px;
        }

        .menu-label {
            font-size: 11px;
            color: #999;
            font-weight: 600;
            padding: 10px 20px 6px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: #444;
            text-decoration: none;
            font-size: 14px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.2s;
        }

        .sidebar a:hover {
            background: #e8f4fd;
            color: #1a7abf;
        }

        .sidebar a.active {
            background: #1a7abf;
            color: #fff;
            font-weight: 600;
        }

        hr.sidebar-divider {
            border: none;
            border-top: 1px solid #eee;
            margin: 10px 20px;
        }

        .sidebar-user {
            margin-top: auto;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-top: 1px solid #eee;
        }

        .sidebar-user .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #c8e6f5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #1a7abf;
            font-size: 16px;
        }

        .sidebar-user .info .name {
            font-size: 13px;
            font-weight: 700;
            color: #222;
        }

        .sidebar-user .info .role {
            font-size: 11px;
            color: #999;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 240px;
            flex: 1;
            padding: 32px;
            min-height: 100vh;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo">📘</div>
    </div>

    <div class="menu-label">MAIN MENU</div>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        Quản trị hệ thống
    </a>
    <a href="{{ route('admin.categories.index') }}"
       class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        Quản lý thể loại sách
    </a>
    <a href="{{ route('admin.publishers.index') }}"
       class="{{ request()->routeIs('admin.publishers.*') ? 'active' : '' }}">
        Quản lý nhà xuất bản
    </a>
    <a href="{{ route('admin.majors.index') }}"
       class="{{ request()->routeIs('admin.majors.*') ? 'active' : '' }}">
        Quản lý ngành
    </a>
    <a href="{{ route('admin.readers.index') }}"
       class="{{ request()->routeIs('admin.readers.*') ? 'active' : '' }}">
        Quản lý độc giả
    </a>
    <a href="{{ route('admin.books.index') }}"
       class="{{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
        Quản lý sách
    </a>
    <a href="{{ route('admin.librarians.index') }}"
       class="{{ request()->routeIs('admin.librarians.*') ? 'active' : '' }}">
        Quản lý thủ thư
    </a>
    <a href="{{ route('admin.borrowings.index') }}"
       class="{{ request()->routeIs('admin.borrowings.*') ? 'active' : '' }}">
        Quản lý mượn sách
    </a>
    <a href="{{ route('admin.school_years.index') }}"
       class="{{ request()->routeIs('admin.school_years.*') ? 'active' : '' }}">
        Quản lý năm học
    </a>
    <a href="{{ route('admin.classes.index') }}"
       class="{{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
        Quản lý lớp
    </a>
    <a href="{{ route('admin.news.index') }}">Quản lý tin tức</a>

    <hr class="sidebar-divider">
    <div class="menu-label">SUPPORT</div>

    <a href="#">️ Cài đặt</a>
    <a href="#"> Hỗ trợ</a>
    <form method="POST" action="{{ route('admin.logout') }}" style="margin: 2px 10px;">
        @csrf
        <button type="submit" style="width:100%; padding:10px; background:none; border:none;
            text-align:left; cursor:pointer; color:#e74c3c; font-size:14px; border-radius:8px;">
            🚪 Đăng xuất
        </button>
    </form>

    <div class="sidebar-user">
        <div class="avatar">A</div>
        <div class="info">
            <div class="name">{{ Session::get('admin.name') }}</div>
            <div class="role">Admin</div>
        </div>
    </div>
</div>

<div class="main-content">
    @yield('content')
</div>

</body>
</html>
