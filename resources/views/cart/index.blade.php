@extends('cakeshop.layouts.master')

@section('content')
<div class="inner-header">
    <div class="container">
        <div class="pull-left">
            <h6 class="inner-title">Giỏ hàng</h6>
        </div>
        <div class="pull-right">
            <div class="beta-breadcrumb font-large">
                <a href="/">Trang chủ</a> / <span>Giỏ hàng</span>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</div>

<div class="container">
    <div id="content">
        @if(session('cart') && count(session('cart')) > 0)
        <div class="table-responsive">
            <table class="shop_table beta-shopping-cart-table" cellspacing="0">
                <thead>
                    <tr>
                        <th class="product-name">Sản phẩm</th>
                        <th class="product-price">Giá</th>
                        <th class="product-quantity">Số lượng</th>
                        <th class="product-subtotal">Tổng</th>
                        <th class="product-remove">Xoá</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalPrice = 0; @endphp
                    @foreach(session('cart') as $id => $details)
                    @php 
                        $subtotal = $details['price'] * $details['quantity'];
                        $totalPrice += $subtotal;
                    @endphp
                    <tr class="cart_item">
                        <td class="product-name">
                            <div class="media">
                                <img class="pull-left" src="{{ asset($details['image']) }}" alt="" style="width: 80px; height: 80px; object-fit: cover;">
                                <div class="media-body" style="padding-top:20px;">
                                    <p class="font-large table-title">{{ $details['name'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="product-price">
                            <span class="amount">{{ number_format($details['price']) }}đ</span>
                        </td>
                        <td class="product-quantity">
                            <form action="{{ route('cart.update', $id) }}" method="GET">
                                <div class="input-group" style="width: 120px;">
                                  <input type="number"name="quantity" value="{{ $details['quantity'] }}" min="1" class="form-control text-center" style="height:34px;">
                                  <span class="input-group-btn">
                                    <button class="btn btn-default" type="submit" style="height:34px; padding: 6px 12px;"><i class="fa fa-refresh"></i></button>
                                  </span>
                                </div>
                            </form>
                        </td>
                        <td class="product-subtotal">
                            <span class="amount">{{ number_format($subtotal) }}đ</span>
                        </td>
                        <td class="product-remove">
                            <a href="{{ route('cart.remove', $id) }}" class="remove" title="Xóa bỏ"><i class="fa fa-trash-o" style="font-size:24px; color:red"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="cart-collaterals">
            <div class="cart-totals pull-right">
                <div class="cart-totals-inner">
                    <h4 class="cart-total-title">Tổng đơn hàng</h4>
                    
                    <div class="cart-subtotal">
                        <p class="pull-left">Tạm tính</p>
                        <p class="pull-right"><span class="amount">{{ number_format($totalPrice) }}đ</span></p>
                        <div class="clearfix"></div>
                    </div>
                    <div class="cart-subtotal">
                        <p class="pull-left">Phí giao hàng</p>
                        <p class="pull-right">Miễn phí</p>
                        <div class="clearfix"></div>
                    </div>
                    <div class="cart-total">
                        <p class="pull-left">Tổng cộng</p>
                        <p class="pull-right"><span class="amount" style="font-size: 24px; color: red;">{{ number_format($totalPrice) }}đ</span></p>
                        <div class="clearfix"></div>
                    </div>
                </div>
                <div class="space10">&nbsp;</div>
                <a href="{{ route('cart.clear') }}" class="beta-btn primary text-center" style="float:left; margin-right: 10px; background-color:#888;">Xoá giỏ hàng</a>
                <a href="{{ route('checkout.index') }}" class="beta-btn primary text-center">Tiến hành thanh toán <i class="fa fa-chevron-right"></i></a>
            </div>
            <div class="clearfix"></div>
        </div>
        @else
        <div class="alert alert-info text-center" style="margin: 50px 0;">
            <p style="font-size: 18px; margin-bottom: 20px;">Giỏ hàng của bạn đang trống!</p>
            <a href="/" class="beta-btn primary">Tiếp tục mua hàng <i class="fa fa-chevron-right"></i></a>
        </div>
        @endif
    </div> <!-- #content -->
</div> <!-- .container -->
@endsection
