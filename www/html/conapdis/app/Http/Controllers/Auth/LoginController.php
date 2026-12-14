<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Validation\ValidationException;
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
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function redirectTo()
    {
        if (auth()->user()->is_admin) {
            //return '/admin';
            return '/admin/home';
        }
        return '/admin/home';
        //return '/admin';
    }

    /* public function logout(Request $request)
    {

        if ($request->wantsJson()) {
            return response(null, Response::HTTP_NO_CONTENT);
        }
    } */

    protected function loggedOut(Request $request)
    {

        if ($request->wantsJson()) {
            return response(null, Response::HTTP_NO_CONTENT);
        }
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (
            method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)
        ) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $user = User::with(['busine', 'role', 'position', 'country', 'state', 'municipality', 'parishe'])
            ->where('email', $request->email)
            ->orWhere('username', $request->email)
            ->first();
        //dd($user);

        if ($user) {
            if (!$user->enabled) {
                return redirect("login")->withSuccess('Su usuario se encuentra inactivo. No puede iniciar sesión.');
            }
            //dd($user->busine);
            if ($user->is_user_busine) {
                return redirect("login")->withSuccess('Usuario invalido para este entorno');
            }
        }

        if ($this->attemptLogin($request)) {

            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }

            return $this->sendLoginResponse($request);
        }

        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }

    public function username()
    {

        $loginData = request()->input('email');
        $fieldName = filter_var($loginData, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        request()->merge([$fieldName => $loginData]);

        return $fieldName;
        //return property_exists($this, 'username') ? $this->username() : 'email';
    }
}
