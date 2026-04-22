@extends('cakeshop.layouts.master')

@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Danh mục: {{ $name }}</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="/">Trang chủ</a> / <span>Danh mục</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content" class="space-top-none">
        <div class="main-content">
            <div class="space60">&nbsp;</div>
            <div class="row">
                <div class="col-sm-3">
                    <ul class="aside-menu">
                        <li><a href="{{ route('category', 'Bánh kem') }}">Bánh kem</a></li>
                        <li><a href="{{ route('category', 'Bánh crepe') }}">Bánh crepe</a></li>
                        <li><a href="{{ route('category', 'Cupcake') }}">Cupcake</a></li>
                    </ul>
                </div>
                <div class="col-sm-9">
                    <div class="beta-products-list">
                        <h4>Sản phẩm thuộc: {{ $name }}</h4>
                        <div class="beta-products-details">
                            <p class="pull-left">Tìm thấy {{ count($products) }} sản phẩm</p>
                            <div class="clearfix"></div>
                        </div>

                        <div class="row">
                            @foreach($products as $product)
                            <div class="col-sm-4" style="margin-bottom: 20px;">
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
                        <div class="space40">&nbsp;</div>
                        <div class="text-center">
                            {{ $products->links() }}
                        </div>
                    </div> <!-- .beta-products-list -->
                </div>
            </div> <!-- end section with sidebar and main content -->
        </div> <!-- .main-content -->
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
