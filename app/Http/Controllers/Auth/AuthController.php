<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function getLogin()
    {
        return view('oilshop.login');
    }

    public function postLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Merge cart
            $user = Auth::user();
            $sessionCart = session()->get('cart', []);
            $dbCart = $user->cart_data ?? [];

            foreach ($sessionCart as $id => $details) {
                if (isset($dbCart[$id])) {
                    $dbCart[$id]['quantity'] += $details['quantity'];
                } else {
                    $dbCart[$id] = $details;
                }
            }

            session()->put('cart', $dbCart);
            $user->cart_data = $dbCart;
            $user->save();

            if ($user->is_admin) {
                return redirect()->intended('/admin')->with('success', 'Chào mừng Admin!');
            }
            
            return redirect()->intended('/')->with('success', 'Đăng nhập thành công!');
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không chính xác.',
        ]);
    }

    public function getRegister()
    {
        return view('oilshop.register');
    }

    public function postRegister(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
        ]);

        try {
            $sentData = [
                'title' => 'Chào mừng bạn đến với ' . config('app.name') . '!',
                'body' => 'Tài khoản của bạn đã được đăng ký thành công. Cảm ơn bạn đã trở thành một phần của chúng tôi!'
            ];
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\SendMail($sentData));
        } catch (\Exception $e) {
            \Log::error("Welcome mail failed: " . $e->getMessage());
        }

        return redirect()->route('login')->with('success', 'Đăng ký thành công. Vui lòng kiểm tra email và đăng nhập!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Bạn đã đăng xuất.');
    }

    public function getInputEmail()
    {
        return view('emails.input-email');
    }

    public function postInputEmail(Request $req)
    {
        $email = $req->txtEmail;
        // validate
        $req->validate([
            'txtEmail' => 'required|email'
        ]);

        // kiểm tra có user có email như vậy không
        $user = User::where('email', $email)->first();

        if ($user) {
            $newPassword = \Illuminate\Support\Str::random(8);
            $user->password = Hash::make($newPassword);
            $user->save();

            //gửi mật khẩu reset tới email
            $sentData = [
                'title' => 'Mật khẩu mới của bạn là:',
                'body' => $newPassword
            ];
            
            \Illuminate\Support\Facades\Mail::to($email)->send(new \App\Mail\SendMail($sentData));
            
            \Illuminate\Support\Facades\Session::flash('success', 'Đã gửi mật khẩu mới vào email của bạn thành công!');
            return redirect()->route('login'); 
        } else {
            return redirect()->route('getInputEmail')->with('message', 'Email của bạn không tồn tại trong hệ thống');
        }
    }
}
