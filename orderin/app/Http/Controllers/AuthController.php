<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function formDaftar()
    {
        if (Auth::check() && Auth::user()->role === 'pembeli') {
            return redirect()->route('menu');
        }
        return view('daftar');
    }

    // Pembeli tanpa password: nama + email saja (lihat OQ-2 di PRD).
    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:50',
            'email' => 'required|email|max:100',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 huruf.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
        ]);

        $user = User::where('email', $data['email'])->first();

        if ($user && $user->role !== 'pembeli') {
            return back()->withInput()->withErrors(['email' => 'Email ini tidak bisa dipakai untuk memesan.']);
        }

        if (!$user) {
            $user = new User();
            $user->forceFill([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make(Str::random(40)),
                'role' => 'pembeli',
            ])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('menu'));
    }

    public function formAdmin()
    {
        return view('admin.login');
    }

    public function loginAdmin(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($cred + ['role' => 'admin'])) {
            $request->session()->regenerate();
            return redirect()->route('admin.pesanan');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logoutAdmin(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
