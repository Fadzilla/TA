<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
    // Menampilkan data akun
    public function index(Request $request)
    {
        $cari  = $request->input('cari');
        $jenis = $request->input('jenis');

        $daftarAkun = Akun::when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('kode_akun', 'like', "%{$cari}%")
                      ->orWhere('nama_akun', 'like', "%{$cari}%");
                });
            })
            ->when($jenis, fn ($query) => $query->where('jenis_akun', $jenis))
            ->orderBy('kode_akun', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('akun.index', compact('daftarAkun', 'cari', 'jenis'));
    }

    // Form tambah akun
    public function create()
    {
        // Kode berikutnya untuk setiap jenis, dipakai form untuk menampilkan
        // kode otomatis begitu jenis akun dipilih
        $kodeOtomatis = [];
        foreach (array_keys(Akun::HEADER) as $jenis) {
            $kodeOtomatis[$jenis] = $this->generateKode($jenis);
        }

        return view('akun.create', compact('kodeOtomatis'));
    }

    // Menyimpan data akun
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_akun'      => 'required|string|max:100',
            'jenis_akun'     => ['required', Rule::in(array_keys(Akun::HEADER))],
            'posisi_nominal' => ['required', Rule::in(Akun::POSISI)],
        ]);

        // Kode dibuat sesuai header jenis akun
        $validated['kode_akun'] = $this->generateKode($validated['jenis_akun']);

        Akun::create($validated);

        return redirect()->route('akun.index')
            ->with('success', 'Akun ' . $validated['kode_akun'] . ' berhasil ditambahkan.');
    }

    /**
     * Membuat kode akun otomatis sesuai header jenis akun.
     * Harta = 1 -> 111, 112, 113, ...
     * Kewajiban = 2 -> 211, 212, ...
     * Modal = 3 -> 311, ...
     * Pendapatan = 4 -> 411, 412, ...
     * Beban = 5 -> 511, ...
     */
    private function generateKode(string $jenis): string
    {
        $header = Akun::HEADER[$jenis];           // contoh: Harta -> 1
        $kodePertama = $header * 100 + 11;        // contoh: 1 -> 111

        $kodeTerakhir = Akun::where('kode_akun', 'like', $header . '%')
            ->pluck('kode_akun')
            ->map(fn ($kode) => (int) $kode)
            ->filter(fn ($kode) => $kode >= $kodePertama && $kode < ($header + 1) * 100)
            ->max();

        return (string) ($kodeTerakhir ? $kodeTerakhir + 1 : $kodePertama);
    }
}