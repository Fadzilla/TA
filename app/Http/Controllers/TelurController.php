<?php

namespace App\Http\Controllers;

use App\Models\RiwayatHarga;
use App\Models\Telur;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreTelurRequest;
use App\Http\Requests\UpdateTelurRequest;

class TelurController extends Controller
{
    // Menampilkan data telur
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $daftarTelur = Telur::when($cari, function ($query) use ($cari) {
                $query->where('kode_telur', 'like', "%{$cari}%")
                      ->orWhere('jenis', 'like', "%{$cari}%");
            })
            ->orderBy('kode_telur', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('telur.index', compact('daftarTelur', 'cari'));
    }

    // Riwayat harga satu jenis telur, per hari (harga butir & harga sak)
    public function riwayatHarga(Telur $telur)
    {
        $daftarRiwayat = RiwayatHarga::where('kode_telur', $telur->kode_telur)
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('telur.riwayat-harga', compact('telur', 'daftarRiwayat'));
    }

    // Form tambah telur
    public function create()
    {
        $kodeOtomatis = $this->generateKode();

        return view('telur.create', compact('kodeOtomatis'));
    }

    // Menyimpan data telur
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        // Kode dibuat ulang saat simpan, supaya tidak bentrok
        $validated['kode_telur'] = $this->generateKode();

        Telur::create($validated);

        return redirect()->route('telur.index')
            ->with('success', 'Data telur ' . $validated['kode_telur'] . ' berhasil ditambahkan.');
    }

    /**
     * Membuat kode telur otomatis: TL01, TL02, TL03, ...
     */
    private function generateKode(): string
    {
        $prefix = 'TL';

        $nomorTerakhir = Telur::where('kode_telur', 'like', $prefix . '%')
            ->pluck('kode_telur')
            ->map(fn ($kode) => (int) substr($kode, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad($nomorTerakhir + 1, 2, '0', STR_PAD_LEFT);
    }

    // Aturan validasi: jenis diketik bebas, wajib diisi, dan tidak boleh sama dengan yang sudah ada
    private function rules(?string $kodeLama = null): array
    {
        return [
            'jenis' => [
                'required', 'string', 'max:50',
                Rule::unique('telur', 'jenis')->ignore($kodeLama, 'kode_telur'),
            ],
        ];
    }

    // Pesan error dalam bahasa Indonesia
    private function messages(): array
    {
        return [
            'jenis.required' => 'Jenis telur wajib diisi.',
            'jenis.max'      => 'Jenis telur maksimal 50 karakter.',
            'jenis.unique'   => 'Jenis telur ini sudah ada.',
        ];
    }
}