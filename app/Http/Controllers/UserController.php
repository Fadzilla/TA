<?php

namespace App\Http\Controllers;

use App\Models\user;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan data user
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $daftarUser = user::when($cari, function ($query) use ($cari) {
                $query->where('kode_user', 'like', "%{$cari}%")
                      ->orWhere('nama', 'like', "%{$cari}%")
                      ->orWhere('username', 'like', "%{$cari}%");
            })
            ->orderBy('kode_user', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('user.index', compact('daftarUser', 'cari'));
    }

    // Pesan error dalam bahasa Indonesia
    private function messages(): array
    {
        return [
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip (-), dan garis bawah (_), tanpa spasi.',
            'username.unique'     => 'Username ini sudah dipakai, coba yang lain.',
            'password.min'        => 'Password minimal 6 karakter.',
            'password.confirmed'  => 'Konfirmasi password tidak sama.',
        ];
    }
}