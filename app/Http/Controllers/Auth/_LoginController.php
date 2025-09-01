<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        // $this->middleware('guest:admin')->except(array('showAdminLoginForm', 'logoutAdmin'));
        // $this->middleware('guest:lab')->except('logout');
        // $this->middleware('guest:dent')->except('logout');
        // $this->middleware('guest:tech')->except('logout');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/login');
    }

    //////admin////
    public function showAdminLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->guest(route('adminDashboard'));
        } else {
            return view('auth.login_admin', ['url' => 'admin']);
        }
    }

    public function adminLogin(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required|email',
            'password' => 'required|min:6'
        ]);

        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password], $request->get('remember'))) {
            return redirect()->intended('/admin');
        }
        return back()->withInput($request->only('email', 'remember'));
    }

    public function logoutAdmin(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect()->guest(route('adminLogin'));
    }
    /////////////

    //////lab////
    public function showLabLoginForm()
    {
        if (Auth::guard('lab')->check()) {
            return redirect()->guest(route('labDashboard'));
        } else {
            return view('auth.login_lab', ['url' => 'lab']);
        }
    }

    public function labLogin(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required|email',
            'password' => 'required|min:6'
        ]);

        if (Auth::guard('lab')->attempt(['email' => $request->email, 'password' => $request->password], $request->get('remember'))) {
            return redirect()->intended('/lab');
        }
        return back()->withInput($request->only('email', 'remember'));
    }

    public function logoutLab(Request $request)
    {
        Auth::guard('lab')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect()->guest(route('labLogin'));
    }
    /////////////

    //////dent////
    public function showDentLoginForm()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->guest(route('dentDashboard'));
        } else {
            return view('dent.auth.login', ['url' => 'dent']);
        }
    }

    public function dentLogin(Request $request)
    {
        $this->validate($request, [
            'mobile'   => 'required|numeric',
            'password' => 'required'
        ]);

        if (Auth::guard('web')->attempt(['mobile' => $request->mobile, 'password' => $request->password], $request->get('remember'))) {
            return redirect()->intended('/dent');
        }
        return back()->withInput($request->only('mobile', 'remember'));
    }

    public function logouDent(Request $request)
    {
        Auth::guard('dent')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect()->guest(route('dentLogin'));
    }
    /////////////

    //////tech////
    public function showTechLoginForm()
    {
        if (Auth::guard('tech')->check()) {
            return redirect()->guest(route('techDashboard'));
        } else {
            return view('auth.login_tech', ['url' => 'tech']);
        }
    }

    public function techLogin(Request $request)
    {
        $this->validate($request, [
            'email'   => 'required|email',
            'password' => 'required|min:6'
        ]);

        if (Auth::guard('tech')->attempt(['email' => $request->email, 'password' => $request->password], $request->get('remember'))) {
            return redirect()->intended('/tech');
        }
        return back()->withInput($request->only('email', 'remember'));
    }

    public function logouTech(Request $request)
    {
        Auth::guard('tech')->logout();
        $request->session()->flush();
        $request->session()->regenerate();
        return redirect()->guest(route('techLogin'));
    }
    /////////////
}
