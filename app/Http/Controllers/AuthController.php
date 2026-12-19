<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $customerRole = Role::where('name', 'Customer')->first();

        if (! $customerRole) {
            return back()->withErrors([
                'role' => 'Customer role not found in roles table.',
            ])->withInput();
        }

        $hashedPassword = Hash::make($validated['password']);

        $userData = [
            'role_id' => $customerRole->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password_hash' => $hashedPassword,
            'status' => 'active',
        ];

        if (Schema::hasColumn('users', 'password')) {
            $userData['password'] = $hashedPassword;
        }

        $user = User::create($userData);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')
            ->with('success', 'Welcome! Your customer account has been created.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account is inactive or blocked. Please contact an administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $dashboardRoutes = [
                'Super Admin' => 'super-admin.dashboard',
                'Merchant' => 'merchant.dashboard',
                'Customer' => 'customer.dashboard',
            ];

            $routeName = $dashboardRoutes[$user->role?->name] ?? 'home';

            return redirect()->intended(route($routeName));
        }

        throw ValidationException::withMessages([
            'email' => 'Invalid email or password.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
