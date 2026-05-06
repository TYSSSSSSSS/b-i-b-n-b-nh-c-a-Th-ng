<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TYS Bike - Phụ tùng xe máy chính hãng')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Lexend:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}?v={{ time() }}">
    @yield('css')
</head>
<body>
    <header class="glass">
        <div class="container">
            <div class="nav-top">
                <a href="{{ route('home') }}" class="logo">
                    <h1 style="color: red; font-weight: 800; font-size: 24px;">TYS<span style="color: red;">BIKE</span></h1>
                </a>
                
                <form action="{{ route('home') }}" method="GET" class="search-bar">
                    <input type="text" name="s" id="search-input" placeholder="Tìm kiếm sản phẩm..." value="{{ request('s') }}" autocomplete="off">
                    <button type="submit" style="background: none; border: none; cursor: pointer;">
                        <i class="fa fa-search"></i>
                    </button>
                    <div id="search-suggestions" class="glass" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1001; margin-top: 10px; border-radius: 12px; max-height: 300px; overflow-y: auto;"></div>
                </form>

                <div class="nav-actions">
                    <button id="theme-toggle" class="btn" style="background: none; border: none; font-size: 20px; color: var(--text);">
                        <i class="fa fa-moon"></i>
                    </button>
                    @auth
                        <div class="user-menu" style="display: flex; gap: 15px; align-items: center;">
                            <a href="{{ route('profile') }}" style="font-weight: 600;" title="Trang cá nhân">
                                <i class="fa fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <div style="background: var(--primary); color: white; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                                <i class="fa fa-star"></i> {{ number_format(Auth::user()->loyalty_points) }} điểm
                            </div>
                            <a href="{{ route('orders.index') }}" style="font-size: 14px; color: var(--text-light);" title="Lịch sử đơn hàng">
                                <i class="fa fa-receipt"></i> Đơn hàng
                            </a>
                            @if(Auth::user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" style="color: var(--primary); font-weight: 700;">[Admin]</a>
                            @endif
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: #ef4444;" title="Đăng xuất"><i class="fa fa-sign-out"></i></a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}"><i class="fa fa-user"></i> Đăng nhập</a>
                        <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 8px 20px;">Đăng ký</a>
                    @endauth
                    
                    <a href="{{ route('cart.index') }}" style="position: relative;">
                        <i class="fa fa-shopping-cart" style="font-size: 20px;"></i>
                        <span style="position: absolute; top: -8px; right: -10px; background: var(--primary); color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px;">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
        <div class="nav-bottom">
            <div class="container">
                <ul class="nav-links">
                    <li><a href="{{ route('home') }}">Trang chủ</a></li>
                    @foreach(\App\Models\Category::all() as $category)
                        <li><a href="{{ route('category', $category->slug) }}">{{ $category->name }}</a></li>
                    @endforeach
                    <li><a href="{{ route('contact') }}">Liên hệ</a></li>
                </ul>
            </div>
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="container" style="margin-top: 20px;">
                <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: var(--radius); border: 1px solid #bbf7d0;">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container" style="margin-top: 20px;">
                <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: var(--radius); border: 1px solid #fecaca;">
                    <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="container" style="margin-top: 20px;">
                <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: var(--radius); border: 1px solid #fecaca;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h1 style="color: red; font-weight: 800; font-size: 24px; margin-bottom: 20px;">TYS<span style="color: red;">BIKE</span></h1>
                    <p>Chuyên cung cấp phụ tùng xe máy chính hãng, cao cấp cho mọi dòng xe.</p>
                </div>
                <div class="footer-col">
                    <h4>Liên kết</h4>
                    <ul>
                        <li><a href="/">Trang chủ</a></li>
                        <li><a href="/about">Giới thiệu</a></li>
                        <li><a href="/contact">Liên hệ</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Hỗ trợ</h4>
                    <ul>
                        <li><a href="#">Chính sách bảo mật</a></li>
                        <li><a href="#">Điều khoản sử dụng</a></li>
                        <li><a href="#">Hướng dẫn mua hàng</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Liên hệ</h4>
                    <p><i class="fa fa-map-marker"></i> 99 tô hiến thành,ngủ hành sơn,Đà Nẵng</p>
                    <p><i class="fa fa-phone"></i> 0366103971</p>
                    <p><i class="fa fa-envelope"></i> Ty24092006@gmail.com</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Messenger Chat -->
    <div id="messenger-chat" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <a href="https://www.facebook.com/tran.thang.203527" target="_blank" style="background: #0084ff; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-lg); font-size: 24px;">
            <i class="fab fa-facebook-messenger"></i>
        </a>
    </div>

    <!-- Live Toast Container -->
    <div id="live-toast-container" style="position: fixed; bottom: 100px; left: 20px; z-index: 9999;"></div>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
    <script src="{{ asset('assets/js/features.js') }}"></script>
    @yield('js')
</body>
</html>
