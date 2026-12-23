<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek username & password ke tabel "user"
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang, ' . Auth::user()->nama . '!');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah.');
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses register
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('user', 'username')],
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama.required'       => 'Nama wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip (-), dan garis bawah (_), tanpa spasi.',
            'username.unique'     => 'Username ini sudah dipakai, coba yang lain.',
            'password.required'   => 'Password wajib diisi.',
            'password.min'        => 'Password minimal 6 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak sama.',
        ]);

        // Kode user dibuat otomatis
        $validated['kode_user'] = $this->generateKode();

        // Password otomatis di-hash oleh model User (cast 'hashed')
        User::create($validated);

        // Tidak langsung login: diarahkan ke halaman login dulu
        return redirect()->route('login')
            ->withInput(['username' => $validated['username']])
            ->with('success', 'Registrasi berhasil! Silakan login dengan akun barumu.');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }

    /**
     * Membuat kode user otomatis: US001, US002, US003, ...
     * (format sama dengan yang dipakai di UserController)
     */
    private function generateKode(): string
    {
        $prefix = 'US';

        $nomorTerakhir = User::where('kode_user', 'like', $prefix . '%')
            ->pluck('kode_user')
            ->map(fn ($kode) => (int) substr($kode, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad($nomorTerakhir + 1, 3, '0', STR_PAD_LEFT);
    }
}