<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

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
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function username()
    {
        return 'identity';
    }

    protected function credentials(Request $request)
    {
        $identity = $request->input($this->username());
        
        // Check if identity is email or username
        $field = filter_var($identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
        return [
            $field => $identity,
            'password' => $request->input('password'),
            'is_active' => true,
        ];
    }

    protected function authenticated(Request $request, $user)
    {
        logActivity('LOGIN', 'Auth', "Pengguna {$user->name} berhasil masuk.", $user->id);
    }

    public function logout(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            logActivity('LOGOUT', 'Auth', "Pengguna {$user->name} keluar dari sistem.", $user->id);
        }

        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->loggedOut($request) ?: redirect('/');
    }
}
