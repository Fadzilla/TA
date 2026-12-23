<?php

namespace App\Http\Controllers;

use App\Models\pelanggan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\StorepelangganRequest;
use App\Http\Requests\UpdatepelangganRequest;

class PelangganController extends Controller
{
    // Menampilkan data pelanggan
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $daftarPelanggan = Pelanggan::when($cari, function ($query) use ($cari) {
                $query->where('kode_pelanggan', 'like', "%{$cari}%")
                      ->orWhere('nama', 'like', "%{$cari}%")
                      ->orWhere('no_hp', 'like', "%{$cari}%");
            })
            ->orderBy('kode_pelanggan', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', compact('daftarPelanggan', 'cari'));
    }

    // Form tambah pelanggan
    public function create()
    {
        $kodeOtomatis = $this->generateKode();

        return view('pelanggan.create', compact('kodeOtomatis'));
    }

    // Menyimpan data pelanggan
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        // Kode dibuat ulang saat simpan, supaya tidak bentrok
        $validated['kode_pelanggan'] = $this->generateKode();

        Pelanggan::create($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan ' . $validated['kode_pelanggan'] . ' berhasil ditambahkan.');
    }

    // Form edit pelanggan
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    // Menyimpan perubahan data pelanggan.
    // Data lain (penjualan, piutang, laporan) mengambil nama & no HP lewat kode_pelanggan,
    // jadi semua tampilan ikut berubah otomatis.
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan ' . $pelanggan->kode_pelanggan . ' berhasil diperbarui.');
    }

    /**
     * Membuat kode pelanggan otomatis: PL0001, PL0002, PL0003, ...
     */
    private function generateKode(): string
    {
        $prefix = 'PL';

        $nomorTerakhir = Pelanggan::where('kode_pelanggan', 'like', $prefix . '%')
            ->pluck('kode_pelanggan')
            ->map(fn ($kode) => (int) substr($kode, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad($nomorTerakhir + 1, 4, '0', STR_PAD_LEFT);
    }

    // Aturan validasi (kode tidak divalidasi karena otomatis)
    private function rules(): array
    {
        return [
            'nama'  => 'required|string|max:100',
            // No HP 11-12 digit angka, contoh: 081263692550
            'no_hp' => ['required', 'regex:/^[0-9]+$/', 'digits_between:11,12'],
        ];
    }

    // Pesan error dalam bahasa Indonesia untuk format no HP
    private function messages(): array
    {
        return [
            'no_hp.required'       => 'No HP wajib diisi.',
            'no_hp.regex'          => 'No HP hanya boleh berisi angka tanpa spasi atau tanda, contoh: 081263692550.',
            'no_hp.digits_between' => 'No HP harus 11 sampai 12 digit, contoh: 081263692550.',
        ];
    }
}
