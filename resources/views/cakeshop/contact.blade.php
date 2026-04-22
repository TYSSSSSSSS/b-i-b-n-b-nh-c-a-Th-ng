@extends('cakeshop.layouts.master')

@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Liên hệ</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="/">Trang chủ</a> / <span>Liên hệ</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="beta-map">
    <div class="abs-fullwidth beta-map wow flipInX">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1m3!1d3919.5204217127534!2d106.69176391480063!3d10.77139369232454!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f3c58619bcbb%3A0xc3afbf5eb1102e77!2zOTAgTMOqIFRo4buLIFJpw6puZywgUGjGsOG7nW5nIELhur9uIFRow6BuaCwgUXXhuq1uIDEsIEjhu5MgQ2jDrSBNaW5o!5e0!3m2!1svi!2s!4v1617260565886!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
</div>

<div class="container">
    <div id="content" class="space-top-none">
        <div class="space50">&nbsp;</div>
        <div class="row">
            <div class="col-sm-8">
                <h2>Bỏ Thư Kín</h2>
                <div class="space20">&nbsp;</div>
                <p>Mọi thắc mắc và yêu cầu xin vui lòng gửi cho chúng tôi qua mẫu dưới đây. Chúng tôi sẽ cố gắng phản hồi nhanh nhất có thể.</p>
                <div class="space20">&nbsp;</div>
                <form action="#" method="post" class="contact-form">	
                    <div class="form-block">
                        <input name="your-name" type="text" placeholder="Tên của bạn (Bắt buộc)">
                    </div>
                    <div class="form-block">
                        <input name="your-email" type="email" placeholder="Email của bạn (Bắt buộc)">
                    </div>
                    <div class="form-block">
                        <input name="your-subject" type="text" placeholder="Chủ đề">
                    </div>
                    <div class="form-block">
                        <textarea name="your-message" placeholder="Tin nhắn..."></textarea>
                    </div>
                    <div class="form-block">
                        <button type="submit" class="beta-btn primary" onclick="alert('Cảm ơn bạn! Thư của bạn đã được gửi thành công.'); return false;">Gửi thư <i class="fa fa-chevron-right"></i></button>
                    </div>
                </form>
            </div>
            <div class="col-sm-4">
                <h2>Thông tin liên hệ</h2>
                <div class="space20">&nbsp;</div>

                <h6 class="contact-title">Địa chỉ</h6>
                <p>
                    90-92 Lê Thị Riêng,<br>
                    Bến Thành, Quận 1 <br>
                    Hồ Chí Minh
                </p>
                <div class="space20">&nbsp;</div>
                <h6 class="contact-title">Kinh doanh / Chăm sóc khách hàng</h6>
                <p>
                    SĐT: 0163 296 7751 <br>
                    <a href="mailto:thang1402bk@gmail.com">thang1402bk@gmail.com</a>
                </p>
            </div>
        </div>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
