<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

 public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'phone' => 'required|string|max:20',
        'address' => 'required|string|max:500',
        'gender' => 'required|in:male,female,other',
        'date_of_birth' => 'required|date',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'phone' => $request->phone,
        'address' => $request->address,
        'gender' => $request->gender,
        'date_of_birth' => $request->date_of_birth,
        'email_verified_at' => now(), // Add this line
    ]);

    // Assign customer role
    $customerRole = Role::where('name', 'customer')->first();
    if ($customerRole) {
        $user->assignRole($customerRole);
    }

    auth()->login($user);

    return redirect()->route('home')
        ->with('success', 'Registration successful! Welcome to our pharmacy.');
}
}