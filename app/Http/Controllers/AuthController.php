<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['username'])
            ->orWhere('nama', $data['username'])
            ->first();

        if (! $user || ! $this->passwordCocok($user, $data['password'])) {
            return back()
                ->withErrors(['username' => 'Nama/Email atau Password salah!'])
                ->onlyInput('username');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $user->isAdmin()
            ? redirect()->route('admin.index')
            : redirect()->route('home');
    }

    private function passwordCocok(User $user, string $password): bool
    {
        if (preg_match('/^[a-f0-9]{32}$/i', $user->password)) {
            if (! hash_equals(strtolower($user->password), md5($password))) {
                return false;
            }

            $user->update(['password' => $password]);

            return true;
        }

        return Hash::check($password, $user->password);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
