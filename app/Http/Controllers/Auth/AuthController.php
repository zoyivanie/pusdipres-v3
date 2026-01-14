<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CmsSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        $data['slider'] = CmsSlider::where('is_active', 1)->take(5)->get();
        return view('fe.pages.home', $data);

        // return view('pages.auth.login');
        // if (Auth::check()) {
        //     return redirect()->route('dashboard.index');
        // } else {
        //     return view('pages.auth.login');
        // }
    }
    public function indexLogin()
    {

        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        } else {
            return view('pages.auth.login');
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            // 'g-recaptcha-response' => 'required|recaptchav3:register,0.5'
        ]);

        $request->merge(['is_active' => '1']);
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (!Auth::user()->hasRole('Developer')) {
                if (Auth::user()->can('Halaman Depan')) {
                    return redirect()->intended(route('dashboard.front.index'));
                }
            }
            return redirect()->intended(route('dashboard.index'));
        }

        return redirect()->back()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        if(Auth::check()){
           if(Auth::user()->hasRole('Umum')){
               Auth::logout();
               return redirect()->route('login');
           }else{
                Auth::logout();
                return redirect()->route('login.admin');
           }
        }else{
            return redirect()->route('login');
        }
       
    }
}
