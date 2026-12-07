<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    
public function store(Request $request): RedirectResponse
{
    $data = $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'last_name'  => ['required', 'string', 'max:100'],
        'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
        'phone'      => ['required', 'string', 'max:20'],
        'password'   => ['required', 'confirmed', Rules\Password::min(8)],
        'terms'      => ['accepted'],
    ]);

    // Generate a unique username from the email
    $base = \Illuminate\Support\Str::slug(
        \Illuminate\Support\Str::before($data['email'], '@'),
        ''
    );

    $username = $base;
    $n = 1;

    while (User::where('username', $username)->exists()) {
        $username = $base . $n++;
    }

    // Create customer account
    $user = User::create([
        'first_name' => $data['first_name'],
        'last_name'  => $data['last_name'],
        'username'   => $username,
        'email'      => $data['email'],
        'phone'      => $data['phone'],
        'password'   => $data['password'],
        'role'       => 'customer',
        'is_active'  => true,
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect()->route('dashboard');
}
}
