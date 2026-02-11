<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    //
    public function index() {
        return view('register');
    }

    public function register(Request $request)
    {
        // Validasi dasar
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:applicant,recruitment',
        ]);

        // Validasi tambahan untuk recruitment
        if($request->role == 'recruitment') {
            $request->validate([
                'company_name' => 'required|string|max:255',
                'company_address' => 'required|string|max:500',
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'company_name' => $request->role == 'recruitment' ? $request->company_name : null,
            'company_address' => $request->role == 'recruitment' ? $request->company_address : null,
        ]);

        Auth::login($user);

        // Redirect berdasarkan role
        if($user->role == 'recruitment') {
            return redirect()->route('recruitment.dashboard');
        } else {
            return redirect()->route('applicant.dashboard');
        }
    }
}