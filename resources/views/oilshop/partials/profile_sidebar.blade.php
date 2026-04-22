<div style="background: white; padding: 25px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow);">
    <div style="text-align: center; margin-bottom: 25px;">
        <div style="width: 80px; height: 80px; background: #f1f5f9; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center;">
            <i class="fa fa-user" style="font-size: 30px; color: var(--secondary);"></i>
        </div>
        <h3 style="font-size: 18px; margin-bottom: 5px;">{{ Auth::user()->name }}</h3>
        <p style="font-size: 14px; color: #64748b;">{{ Auth::user()->email }}</p>
    </div>

    <ul style="list-style: none; padding: 0;">
        <li style="margin-bottom: 10px;">
            <a href="{{ route('profile') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-radius: 8px; text-decoration: none; color: {{ request()->is('profile*') ? 'white' : '#1e293b' }}; background: {{ request()->is('profile*') ? 'var(--secondary)' : 'transparent' }}; transition: 0.3s;">
                <i class="fa fa-user-circle"></i> Thông tin cá nhân
            </a>
        </li>
        <li style="margin-bottom: 10px;">
            <a href="{{ route('orders.index') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-radius: 8px; text-decoration: none; color: {{ request()->is('orders*') ? 'white' : '#1e293b' }}; background: {{ request()->is('orders*') ? 'var(--secondary)' : 'transparent' }}; transition: 0.3s;">
                <i class="fa fa-receipt"></i> Lịch sử đơn hàng
            </a>
        </li>
        <li style="margin-bottom: 10px;">
            <a href="{{ route('favorites') }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-radius: 8px; text-decoration: none; color: {{ request()->is('favorites*') ? 'white' : '#1e293b' }}; background: {{ request()->is('favorites*') ? 'var(--secondary)' : 'transparent' }}; transition: 0.3s;">
                <i class="fa fa-heart"></i> Sản phẩm yêu thích
            </a>
        </li>
        <li style="margin-top: 20px; border-top: 1px solid var(--border); padding-top: 20px;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="width: 100%; display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-radius: 8px; text-decoration: none; border: none; background: transparent; color: #ef4444; font-family: inherit; font-size: inherit; cursor: pointer;">
                    <i class="fa fa-sign-out-alt"></i> Đăng xuất
                </button>
            </form>
        </li>
    </ul>
</div>
