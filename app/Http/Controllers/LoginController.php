<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Register;

class LoginController extends Controller
{
    public function login_view()
    {
        return view('demo.login');
    }

    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Fetch user
        $user = Register::where('email', $request->email)->first();

        // Check credentials
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password');
        }

        // Store session
        session()->put('user', [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
        ]);

        return redirect('/about')->with('success', 'Login successful');
    }
}
