<?php

namespace App\Http\Controllers\Dent\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class AuthController extends Controller
{
    use  AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function loginForm()
    {
        if (Auth::guard('dent')->check()) {
            return redirect('/dent/order/chooseProfile');
        } else {
            return view('dent.auth.login', ['url' => 'dent']);
        }
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'mobile'   => 'required|numeric',
            'password' => 'required'
        ]);

        if (Auth::guard('dent')->attempt(['mobile' => '+966' . $request->mobile, 'password' => $request->password, 'u_type' => 'dent'], $request->get('remember'))) {
            if (Auth::guard('dent')->user()->dentist->status_id == 2) {     //Suspended
                Auth::guard('dent')->logout();
                $request->session()->flush();
                $request->session()->regenerate();
                return back()->withInput($request->only('mobile', 'remember'))->withErrors(['not_auth' => 'Account has been Suspended']);
            }elseif(Auth::guard('dent')->user()->dentist->status_id == 3){      //Deleted
                Auth::guard('dent')->logout();
                $request->session()->flush();
                $request->session()->regenerate();
                return back()->withErrors(['not_auth' => 'Account not found']);
            }
        }
        if ($request->expectsJson()) {
            return response()->json('err', 422);
        }
        return back()->withInput($request->only('mobile', 'remember'))->withErrors(['not_auth' => 'Mobile or Password not true']);
    }

    public function pilotLogin(Request $request, $token)
    {
        $request->headers->set('Authorization', 'Bearer ' . $token);
        $user = Auth::guard('api');
        if ($user->check()) {
            Auth::guard('dent')->login($user->user());
        }
        return redirect('/dent');
    }

    public function logout(Request $request)
    {
        Auth::guard('dent')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect('/dent/login');
    }
}
