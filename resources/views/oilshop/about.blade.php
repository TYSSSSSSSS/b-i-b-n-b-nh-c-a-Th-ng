@extends('layouts.oilshop')

@section('title', 'Giới thiệu - TYS Bike')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div style="background: linear-gradient(135deg, var(--secondary) 0%, #1e293b 100%); padding: 80px 40px; border-radius: var(--radius); color: white; margin-bottom: 50px; text-align: center;">
        <h1 style="font-size: 3.5rem; font-weight: 800; margin-bottom: 20px;">VỀ CHÚNG TÔI</h1>
        <p style="font-size: 1.2rem; opacity: 0.8; max-width: 800px; margin: 0 auto;">TYS Bike - Thiên đường đồ chơi xe & giải pháp nâng cấp xe máy chuyên nghiệp.</p>
    </div>

    <div style="display: flex; gap: 60px; align-items: center; margin-bottom: 80px;">
        <div style="flex: 1;">
            <img src="https://images.unsplash.com/photo-1612626256698-92764f691b0f?q=80&w=800&auto=format&fit=crop" alt="Motorcycle Parts" style="width: 100%; border-radius: 20px; box-shadow: var(--shadow-lg);">
        </div>
        <div style="flex: 1;">
            <h2 style="font-weight: 800; color: var(--secondary); margin-bottom: 25px;">Hành trình <span>Đam mê</span></h2>
            <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-light); margin-bottom: 20px;">
                TYS Bike ra đời từ niềm đam mê mãnh liệt với việc cá nhân hóa và nâng cấp xe máy. Chúng tôi tin rằng mỗi chiếc xe đều có một cá tính riêng, và việc trang bị các món đồ chơi chất lượng sẽ giúp chủ xe thể hiện phong cách đó một cách trọn vẹn nhất.
            </p>
            <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-light);">
                Bên cạnh việc cung cấp các dòng đồ chơi xe đa dạng, chúng tôi vẫn duy trì các dòng phụ tùng bảo dưỡng và dầu nhớt cao cấp như một giải pháp toàn diện để chăm sóc "xế yêu" của bạn từ trong ra ngoài.
            </p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 80px;">
        <div style="background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); text-align: center;">
            <i class="fa fa-award" style="font-size: 40px; color: var(--primary); margin-bottom: 20px;"></i>
            <h3 style="font-weight: 800; margin-bottom: 15px;">Chính hãng 100%</h3>
            <p style="color: var(--text-light);">Cam kết mọi sản phẩm đều được nhập khẩu chính ngạch, có nguồn gốc xuất xứ rõ ràng.</p>
        </div>
        <div style="background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); text-align: center;">
            <i class="fa fa-cogs" style="font-size: 40px; color: var(--secondary); margin-bottom: 20px;"></i>
            <h3 style="font-weight: 800; margin-bottom: 15px;">Đa dạng mẫu mã</h3>
            <p style="color: var(--text-light);">Cung cấp đầy đủ các loại phụ tùng từ máy móc, dàn áo đến các đồ chơi kiểng cho mọi dòng xe.</p>
        </div>
        <div style="background: white; padding: 40px; border-radius: var(--radius); border: 1px solid var(--border); text-align: center;">
            <i class="fa fa-handshake" style="font-size: 40px; color: #10b981; margin-bottom: 20px;"></i>
            <h3 style="font-weight: 800; margin-bottom: 15px;">Tư vấn tận tâm</h3>
            <p style="color: var(--text-light);">Đội ngũ kỹ thuật viên giàu kinh nghiệm luôn sẵn sàng tư vấn loại phụ tùng phù hợp nhất cho xe bạn.</p>
        </div>
    </div>
</div>
@endsection
