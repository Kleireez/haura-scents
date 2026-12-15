<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $berhasil = Auth::guard('admin')->attempt([
            'username' => trim($kredensial['username']),
            'password' => $kredensial['password'],
            'aktif'    => 1,
        ]);

        if (! $berhasil) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah, atau akun tidak aktif.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'))
            ->with('sukses', 'Selamat datang, ' . Auth::guard('admin')->user()->nama . '.');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('sukses', 'Anda telah keluar dari panel admin.');
    }
}
