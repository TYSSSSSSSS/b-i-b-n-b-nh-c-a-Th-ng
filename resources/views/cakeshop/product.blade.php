@extends('cakeshop.layouts.master')

@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Sản phẩm: {{ $product->name }}</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="/">Trang chủ</a> / <span>Chi tiết sản phẩm</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        <div class="row">
            <div class="col-sm-9">

                <div class="row">
                    <div class="col-sm-4">
                        <img src="{{ asset($product->image) }}" alt="" style="width:100%; border: 1px solid #eee;">
                    </div>
                    <div class="col-sm-8">
                        <div class="single-item-body">
                            <p class="single-item-title" style="font-size: 24px; font-weight: bold">{{ $product->name }}</p>
                            <p class="single-item-price" style="margin-top: 10px;">
                                @if($product->old_price > 0 && $product->old_price > $product->price)
                                    <span class="flash-del" style="font-size: 16px">{{ number_format($product->old_price) }}đ</span>
                                    <span class="flash-sale" style="font-size: 24px; color:red">{{ number_format($product->price) }}đ</span>
                                @else
                                    <span style="font-size: 24px;">{{ number_format($product->price) }}đ</span>
                                @endif
                            </p>
                        </div>

                        <div class="clearfix"></div>
                        <div class="space20">&nbsp;</div>

                        <div class="single-item-desc">
                            <p>Đây là sản phẩm tuyệt vời đến từ shop của chúng tôi. Với nguyên liệu tự nhiên 100%, đảm bảo sức khoẻ cho gia đình bạn.</p>
                        </div>
                        <div class="space20">&nbsp;</div>

                        <p>Danh mục: <b>{{ $product->category }}</b></p>
                        <div class="space20">&nbsp;</div>

                        <form action="{{ route('cart.buyNow', $product->id) }}" method="GET">
                        <div class="single-item-options">
                            <input type="number" name="quantity" class="wc-select" value="1" min="1" max="50">
                            <button type="submit" class="add-to-cart" style="border:none"><i class="fa fa-shopping-cart"></i> Mua Ngay</button>
                            <div class="clearfix"></div>
                        </div>
                        </form>
                    </div>
                </div>

                <div class="space40">&nbsp;</div>
                <div class="woocommerce-tabs">
                    <ul class="tabs">
                        <li><a href="#tab-description">Mô tả</a></li>
                        <li><a href="#tab-reviews">Đánh giá (0)</a></li>
                    </ul>

                    <div class="panel" id="tab-description">
                        <p>Thông tin chi tiết về sản phẩm {{ $product->name }}. Sản phẩm được làm mới mỗi ngày để đảm bảo độ tươi ngon nhất.</p>
                    </div>
                    <div class="panel" id="tab-reviews">
                        <p>Chưa có đánh giá nào.</p>
                    </div>
                </div>
                <div class="space50">&nbsp;</div>
                <div class="beta-products-list">
                    <h4>Sản phẩm liên quan</h4>

                    <div class="row">
                        @foreach($related_products as $rp)
                        <div class="col-sm-4">
                            <div class="single-item">
                                @if($rp->old_price > 0 && $rp->old_price > $rp->price)
                                    <div class="ribbon-wrapper">
                                        <div class="ribbon sale">Sale</div>
                                    </div>
                                @endif
                                <div class="single-item-header">
                                    <a href="{{ route('product.show', $rp->id) }}"><img src="{{ asset($rp->image) }}" alt="" style="height:200px; object-fit:cover;"></a>
                                </div>
                                <div class="single-item-body">
                                    <p class="single-item-title">{{ $rp->name }}</p>
                                    <p class="single-item-price">
                                        @if($rp->old_price > 0 && $rp->old_price > $rp->price)
                                            <span class="flash-del">{{ number_format($rp->old_price) }}đ</span>
                                            <span class="flash-sale" style="color:red">{{ number_format($rp->price) }}đ</span>
                                        @else
                                            <span>{{ number_format($rp->price) }}đ</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="single-item-caption">
                                    <a class="add-to-cart pull-left" href="{{ route('cart.add', $rp->id) }}"><i class="fa fa-shopping-cart"></i></a>
                                    <a class="beta-btn primary" href="{{ route('product.show', $rp->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div> <!-- .beta-products-list -->
            </div>
            <div class="col-sm-3 aside">
                <div class="widget">
                    <h3 class="widget-title">Có thể bạn thích</h3>
                    <div class="widget-body">
                        <div class="beta-sales beta-lists">
                            @foreach($top_products as $tp)
                            <div class="media beta-sales-item">
                                <a class="pull-left" href="{{ route('product.show', $tp->id) }}"><img src="{{ asset($tp->image) }}" alt=""></a>
                                <div class="media-body">
                                    {{ $tp->name }}
                                    <br>
                                    <span class="beta-sales-price">{{ number_format($tp->price) }}đ</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
