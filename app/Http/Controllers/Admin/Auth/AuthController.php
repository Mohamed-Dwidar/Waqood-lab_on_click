<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class AuthController extends Controller
{
    use  AuthenticatesUsers ;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function loginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('/admin/dashboard');
        } else {
            return view('admin.auth.login', ['url' => 'admin']);
        }
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password, 'u_type' => 'admin'], $request->get('remember'))) {
            return redirect('/admin/dashboard');
        }
        if ($request->expectsJson()) {
            return response()->json('err', 422);
        }
        return back()->withInput($request->only('email', 'remember'))->withErrors(['not_auth'=>'Email or Password not true']);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect('/admin/login');
    }
}
