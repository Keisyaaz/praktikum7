<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('customer.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');
        if(Auth::guard('customer')->attempt($credentials)){
            return redirect('/products');
        }
        return back()->withErrors(['email'=>'Email atau password salah']);
    }

    public function logout()
    {
        Auth::guard('customer')->logout();
        return redirect('/login');
    }
}
