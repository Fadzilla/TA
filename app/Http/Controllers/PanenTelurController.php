<?php

namespace App\Http\Controllers;

use App\Models\PanenTelur;
use App\Models\Telur;
use App\Services\Persediaan;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PanenTelurController extends Controller
{
    // Menampilkan data panen telur
    public function index(Request $request)
    {
        $cari    = $request->input('cari');
        $tanggal = $request->input('tanggal');

        $query = PanenTelur::with(['telur', 'user'])
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('kode_panen', 'like', "%{$cari}%")
                      ->orWhereHas('telur', fn ($t) => $t->where('jenis', 'like', "%{$cari}%"));
                });
            })
            ->when($tanggal, fn ($query) => $query->whereDate('tanggal', $tanggal));

        // Total jumlah panen (butir) dari SEMUA data yang sesuai filter, bukan hanya halaman ini.
        // Tanpa filter = total keseluruhan; difilter tanggal = total panen tanggal itu.
        $totalPanen = (int) (clone $query)->sum('jumlah');

        $daftarPanen = $query
            ->orderByDesc('tanggal')
            ->orderByDesc('kode_panen')
            ->paginate(10)
            ->withQueryString();

        return view('panen.index', compact('daftarPanen', 'cari', 'tanggal', 'totalPanen'));
    }

    // Form tambah panen
    public function create()
    {
        $kodeOtomatis = PanenTelur::generateKode();
        $daftarTelur  = Telur::orderBy('kode_telur')->get();

        return view('panen.create', compact('kodeOtomatis', 'daftarTelur'));
    }

    // Menyimpan data panen
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        // Jumlah panen diinput dan disimpan dalam BUTIR (tanpa konversi)

        $validated['kode_panen'] = PanenTelur::generateKode();
        $validated['kode_user']  = auth()->user()->kode_user;

        PanenTelur::create($validated);

        return redirect()->route('panen.index')
            ->with('success', 'Panen ' . $validated['kode_panen'] . ' berhasil dicatat: '
                . number_format($validated['jumlah'], 0, ',', '.') . ' butir.');
    }

    private function rules(): array
    {
        return [
            'tanggal'    => 'required|date|before_or_equal:today',
            'kode_telur' => 'required|exists:telur,kode_telur',
            'jumlah'     => 'required|integer|min:1',
        ];
    }

    private function messages(): array
    {
        return [
            'tanggal.before_or_equal' => 'Tanggal panen tidak boleh melewati hari ini.',
            'kode_telur.required'     => 'Jenis telur wajib dipilih.',
            'jumlah.min'              => 'Jumlah panen minimal 1 butir.',
        ];
    }
}