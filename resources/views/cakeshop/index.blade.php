@extends('cakeshop.layouts.master')

@section('content')
<div class="rev-slider">
    <div class="fullwidthbanner-container">
        <div class="fullwidthbanner">
            <div class="bannercontainer">
                <div class="banner">
                    <ul>
                        <!-- THE FIRST SLIDE -->
                        <li data-transition="boxfade" data-slotamount="20" class="active-revslide"
                            style="width: 100%; height: 100%; overflow: hidden; z-index: 18; visibility: hidden; opacity: 0;">
                            <div class="slotholder" style="width:100%;height:100%;">
                                <div class="tp-bgimg defaultimg" data-lazyload="undefined" data-bgfit="cover"
                                    data-bgposition="center center" data-bgrepeat="no-repeat"
                                    data-lazydone="undefined" src="{{ asset('assets/dest/images/cakeshop_banner.png') }}"
                                    data-src="{{ asset('assets/dest/images/cakeshop_banner.png') }}"
                                    style="background-color: rgba(0, 0, 0, 0); background-repeat: no-repeat; background-image: url('{{ asset('assets/dest/images/cakeshop_banner.png') }}'); background-size: cover; background-position: center center; width: 100%; height: 100%; opacity: 1; visibility: inherit;">
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tp-bannertimer"></div>
        </div>
    </div>
    <!--slider-->
</div>

<div class="container">
    <div id="content" class="space-top-none">
        <div class="main-content">
            <div class="space60">&nbsp;</div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="beta-products-list">
                        @if(request('s'))
                            <h4>Kết quả tìm kiếm cho: "{{ request('s') }}"</h4>
                        @else
                            <h4>Sản phẩm Mới</h4>
                        @endif
                        <div class="beta-products-details">
                            <p class="pull-left">Tìm thấy {{ count($new_products) }} sản phẩm</p>
                            <div class="clearfix"></div>
                        </div>

                        <div class="row">
                            @foreach($new_products as $product)
                            <div class="col-sm-3" style="margin-bottom: 20px;">
                                <div class="single-item">
                                    @if($product->old_price > 0 && $product->old_price > $product->price)
                                        <div class="ribbon-wrapper">
                                            <div class="ribbon sale">Sale</div>
                                        </div>
                                    @endif
                                    <div class="single-item-header">
                                        <a href="{{ route('product.show', $product->id) }}"><img src="{{ asset($product->image) }}" alt="" style="height:250px; object-fit:cover;"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title">{{ $product->name }}</p>
                                        <p class="single-item-price">
                                            @if($product->old_price > 0 && $product->old_price > $product->price)
                                                <span class="flash-del" style="font-size: 14px">{{ number_format($product->old_price) }}đ</span>
                                                <span class="flash-sale" style="font-size: 18px; color:red">{{ number_format($product->price) }}đ</span>
                                            @else
                                                <span style="font-size: 18px;">{{ number_format($product->price) }}đ</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="single-item-caption">
                                        <a class="add-to-cart pull-left" href="{{ route('cart.add', $product->id) }}"><i class="fa fa-shopping-cart"></i></a>
                                        <a class="beta-btn primary" href="{{ route('product.show', $product->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div> <!-- .beta-products-list -->

                    @if(!request('s'))
                    <div class="space50">&nbsp;</div>

                    <div class="beta-products-list">
                        <h4>Sản phẩm Khuyến Mãi / Nổi bật</h4>
                        <div class="beta-products-details">
                            <p class="pull-left">Tìm thấy {{ count($top_products) }} sản phẩm</p>
                            <div class="clearfix"></div>
                        </div>
                        <div class="row">
                            @foreach($top_products as $product)
                            <div class="col-sm-3" style="margin-bottom: 20px;">
                                <div class="single-item">
                                    @if($product->old_price > 0 && $product->old_price > $product->price)
                                        <div class="ribbon-wrapper">
                                            <div class="ribbon sale">Sale</div>
                                        </div>
                                    @endif
                                    <div class="single-item-header">
                                        <a href="{{ route('product.show', $product->id) }}"><img src="{{ asset($product->image) }}" alt="" style="height:250px; object-fit:cover;"></a>
                                    </div>
                                    <div class="single-item-body">
                                        <p class="single-item-title">{{ $product->name }}</p>
                                        <p class="single-item-price">
                                            @if($product->old_price > 0 && $product->old_price > $product->price)
                                                <span class="flash-del" style="font-size: 14px">{{ number_format($product->old_price) }}đ</span>
                                                <span class="flash-sale" style="font-size: 18px; color:red">{{ number_format($product->price) }}đ</span>
                                            @else
                                                <span style="font-size: 18px;">{{ number_format($product->price) }}đ</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="single-item-caption">
                                        <a class="add-to-cart pull-left" href="{{ route('cart.add', $product->id) }}"><i class="fa fa-shopping-cart"></i></a>
                                        <a class="beta-btn primary" href="{{ route('product.show', $product->id) }}">Chi tiết <i class="fa fa-chevron-right"></i></a>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div> <!-- .beta-products-list -->
                    @endif
                </div>
            </div> <!-- end section with sidebar and main content -->

        </div> <!-- .main-content -->
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
