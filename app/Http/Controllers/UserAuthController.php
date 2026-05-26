<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAuthController extends Controller
{
    public function login()
    {
        return view('user.login');
    }

    public function authenticate(Request $request)
    {
        if(Auth::guard('web')->attempt($request->only('email', 'password'))){

            return redirect()->route('user.dashboard');

        }

        return back()->with('error', 'Invalid Credentials');
    }

    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function logout()
    {
        Auth::guard('web')->logout();

        return redirect()->route('user.login');
    }
}