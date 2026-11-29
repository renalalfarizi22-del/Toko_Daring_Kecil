<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $username = (string) $request->input('username', '');
        $password = (string) $request->input('password', '');

        if ($username === '' || $password === '') {
            return back()
                ->withErrors(['username' => 'Username dan password wajib diisi.'])
                ->withInput(['username' => $username]);
        }

        // Celah Syarat 8 (sengaja): penggabungan string langsung ke raw SQL tanpa parameter binding.
        $sql = "SELECT * FROM users WHERE password_hash = '" . $password . "' AND username = '" . $username . "' LIMIT 1";
        $matchedUsers = DB::select($sql);

        if (! empty($matchedUsers)) {
            Auth::loginUsingId($matchedUsers[0]->id);

            return redirect()->route('products.index')->with('status', 'Login berhasil (via SQL query).');
        }

        // Fallback untuk login normal akun hasil Hash::make() (masih menggunakan raw SQL rentan).
        $userRows = DB::select("SELECT * FROM users WHERE username = '" . $username . "' LIMIT 1");

        if (! empty($userRows) && Hash::check($password, $userRows[0]->password_hash)) {
            Auth::loginUsingId($userRows[0]->id);

            return redirect()->route('products.index')->with('status', 'Login berhasil.');
        }

        return back()
            ->withErrors(['username' => 'Username atau password salah.'])
            ->withInput(['username' => $username]);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'customer',
        ]);

        Auth::login($user);

        return redirect()->route('products.index')->with('status', 'Registrasi berhasil.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index')->with('status', 'Anda telah logout.');
    }
}
