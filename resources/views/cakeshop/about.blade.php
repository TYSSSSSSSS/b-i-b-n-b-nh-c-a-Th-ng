@extends('cakeshop.layouts.master')

@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Giới thiệu</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="/">Trang chủ</a> / <span>Giới thiệu</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <div class="our-history">
            <h2 class="text-center wow fadeInDown">Lịch sử hình thành</h2>
            <div class="space35">&nbsp;</div>

            <div class="history-slider">
                <div class="history-navigation">
                    <a data-slide-index="0" href="blog_with_2sidebars_type_e.html" class="circle"><span class="auto-center">2023</span></a>
                    <a data-slide-index="1" href="blog_with_2sidebars_type_e.html" class="circle"><span class="auto-center">2024</span></a>
                    <a data-slide-index="2" href="blog_with_2sidebars_type_e.html" class="circle"><span class="auto-center">2025</span></a>
                    <a data-slide-index="3" href="blog_with_2sidebars_type_e.html" class="circle"><span class="auto-center">2026</span></a>
                </div>

                <div class="history-slides">
                    <div> 
                        <div class="row">
                        <div class="col-sm-5">
                            <img src="{{ asset('assets/dest/images/cakes/cake1.png') }}" alt="" style="width: 100%; border-radius: 10px;">
                        </div>
                        <div class="col-sm-7">
                            <h5 class="other-title">Hành trình đam mê</h5>
                            <p>
                                Cửa hàng Bánh Ngọt của chúng tôi được hình thành từ niềm đam mê làm bánh mãnh liệt. Khởi đầu từ một căn bếp nhỏ, chúng tôi luôn tận tâm mang lại những hương vị tuyệt vời nhất cho mỗi người.
                            </p>
                            <div class="space20">&nbsp;</div>
                            <p>Chúng tôi tập trung vào nguồn nguyên liệu sạch, tươi ngon để đảm bảo sức khỏe. Đội ngũ thợ bánh không ngừng học hỏi và sáng tạo những thiết kế kết hợp cùng hương vị Á-Âu hoàn hảo.</p>
                        </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
        <div class="space50">&nbsp;</div>
        
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
