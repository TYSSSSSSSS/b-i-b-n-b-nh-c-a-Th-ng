<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TYS Bike</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Lexend:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #E1001A;
            --secondary: #0f172a;
            --sidebar-width: 250px;
            --header-height: 70px;
            --background: #f1f5f9;
            --white: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --radius: 12px;
            --font-main: 'Inter', sans-serif;
            --font-heading: 'Lexend', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: var(--font-main); background: var(--background); color: var(--text); }
        h1, h2, h3, h4, h5, h6 { font-family: var(--font-heading); }

        .sidebar {
            width: var(--sidebar-width);
            background: var(--secondary);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
            color: white;
            transition: 0.3s;
        }

        .sidebar h2 {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 40px;
            text-align: center;
        }

        .sidebar .nav-links { list-style: none; }
        .sidebar .nav-links li { margin-bottom: 5px; }
        .sidebar .nav-links li a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar .nav-links li a:hover, .sidebar .nav-links li a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
        }

        .header {
            height: var(--header-height);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            margin: -30px -30px 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
        }

        .stat-card h3 { font-size: 14px; color: #64748b; margin-bottom: 10px; }
        .stat-card p { font-size: 24px; font-weight: 800; color: var(--secondary); }

        .table-container {
            background: var(--white);
            padding: 25px;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            margin-bottom: 30px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 12px; border-bottom: 2px solid var(--border); color: #64748b; font-size: 14px; }
        td { padding: 12px; border-bottom: 1px solid var(--border); font-size: 15px; }

        .btn { padding: 8px 16px; border-radius: 6px; font-weight: 600; cursor: pointer; border: none; font-size: 14px; text-decoration: none; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }

        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-new { background: #dcfce7; color: #166534; }
        .status-shipping { background: #fef9c3; color: #854d0e; }
        .status-delivered { background: #e0f2fe; color: #0369a1; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>OIL ADMIN</h2>
        <ul class="nav-links">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa fa-home"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="fa fa-list"></i> Loại sản phẩm</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="fa fa-box"></i> Sản phẩm</a></li>
            <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fa fa-shopping-cart"></i> Đơn hàng</a></li>
            <li><a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fa fa-users"></i> Người dùng</a></li>
            <li><a href="{{ route('admin.slides.index') }}" class="{{ request()->routeIs('admin.slides.*') ? 'active' : '' }}"><i class="fa fa-images"></i> Slides</a></li>
            <li><a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"><i class="fa fa-envelope"></i> Liên hệ</a></li>
            <li><a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"><i class="fa fa-ticket-alt"></i> Mã giảm giá</a></li>
            <li style="margin-top: 40px;"><a href="{{ route('home') }}"><i class="fa fa-arrow-left"></i> Quay lại Shop</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h3>@yield('page_title', 'Dashboard')</h3>
            <div class="user-info">
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: var(--radius); margin-bottom: 20px; border: 1px solid #bbf7d0;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: var(--radius); margin-bottom: 20px; border: 1px solid #fecaca;">
                <ul style="list-style: none;">
                    @foreach($errors->all() as $error)
                        <li><i class="fa fa-exclamation-circle"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
    <script>
        function generateSlug(sourceId, targetId) {
            let name = document.getElementById(sourceId).value;
            let slug = name.toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300//\u0300-\u036f]/g, '')
                .replace(/[đĐ]/g, 'd')
                .replace(/([^0-9a-z-\s])/g, '')
                .replace(/(\s+)/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-+|-+$/g, '');
            document.getElementById(targetId).value = slug;
        }

        function confirmDelete(id) {
            if (confirm('Bạn có chắc chắn muốn xóa mục này? Thao tác này không thể hoàn tác.')) {
                document.getElementById('delete-form-' + id).submit();
            }
        }
    </script>
</body>
</html>
