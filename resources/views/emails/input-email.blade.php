@extends('layouts.oilshop')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Reset mật khẩu</h4>
                </div>
                <div class="card-body">
                    @if(Session::has('message'))
                        <div class="alert alert-info">{{ Session::get('message') }}</div>
                    @endif

                    <form action='{{ route('postInputEmail') }}' method='POST'>
                        @csrf
                        <div class="form-group mb-3">
                            <label for="txtEmail" class="form-label">Địa chỉ email</label>
                            <input name="txtEmail" id="txtEmail" type="email" class="form-control" placeholder="Nhập địa chỉ email của bạn để nhận mật khẩu mới" value="{{ isset($request->txtEmail) ? $request->txtEmail : '' }}" required>
                        </div>
                        <div class="text-center">
                            <button type='submit' class="btn btn-danger w-100" name="btnGetPassword">Nhận mật khẩu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
