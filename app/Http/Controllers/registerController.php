<?php

namespace App\Http\Controllers;
use App\Models\Register;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class registerController extends Controller
{
    public function register_view(){
        return view('demo.register');
    }
   public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:register,email',
        'phone' => 'required|string|max:20',
        'password' => 'required|string|min:6|confirmed', // uses password_confirmation
    ]);

    Register::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')->with('success', 'Registration successful!');
}

}
