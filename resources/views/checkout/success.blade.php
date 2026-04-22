@extends('cakeshop.layouts.master')

@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Đặt hàng thành công</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="/">Trang chủ</a> / <span>Hoàn tất</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content" class="text-center" style="padding: 100px 0;">
        <i class="fa fa-check-circle " style="font-size: 100px; color: #4CAF50; margin-bottom: 30px;"></i>
        <h2>Cảm ơn bạn đã đặt hàng!</h2>
        <p style="font-size: 18px; margin-top: 20px;">Đơn hàng của bạn đã được ghi nhận. Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất để xác nhận đơn hàng.</p>
        <div class="space30">&nbsp;</div>
        <a href="/" class="beta-btn primary">Quay lại trang chủ <i class="fa fa-chevron-right"></i></a>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
