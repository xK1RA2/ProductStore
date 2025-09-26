<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
class CustomerAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('customer.login');
    }

    public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::guard('customer')->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('customer.index');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ]);
}


    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

          return redirect()->route('customer.login');
    }
    public function showRegisterForm()
{
    return view('customer.register');
}

public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:customers,email',
        'username' => 'required|string|max:255|unique:customers,username',
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    $customer = Customer::create([
        'name' => $request->name,
        'email' => $request->email,
        'username' => $request->username,
        'password' => Hash::make($request->password),
    ]);

    Auth::guard('customer')->login($customer);

    return redirect()->route('customer.index');
}
}
