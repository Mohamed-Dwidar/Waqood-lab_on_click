<?php

namespace App\Http\Controllers\Lab\Auth;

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
        if (Auth::guard('lab')->check()) {
            return redirect('/lab/orders');
        } else {
            return view('lab.auth.login', ['url' => 'lab']);
        }
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('lab')->attempt(['email' => $request->email, 'password' => $request->password, 'u_type' => 'lab'], $request->get('remember'))) {
            return redirect('/lab/orders');
        }
        if ($request->expectsJson()) {
            return response()->json('err', 422);
        }
        return back()->withInput($request->only('email', 'remember'))->withErrors(['not_auth'=>'Email or Password not true']);
    }

    public function logout(Request $request)
    {
        Auth::guard('lab')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect('/lab/login');
    }
}
