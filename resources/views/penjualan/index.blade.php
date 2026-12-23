@extends('app')

@section('title', 'Penjualan')
@section('page_title', 'Transaksi Penjualan')
@section('page_subtitle', 'Penjualan telur tunai dan kredit')

@include('partials.list-style')

@section('content')
    @include('partials.flash')

    <div class="toolbar">
        <form action="{{ route('penjualan.index') }}" method="GET" class="filters">
            <div class="search">
                <i class="bi bi-search"></i>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nomor faktur atau pelanggan...">
            </div>
            <select name="metode" onchange="this.form.submit()">
                <option value="">Semua metode</option>
                <option value="tunai" @selected($metode === 'tunai')>Tunai</option>
                <option value="kredit" @selected($metode === 'kredit')>Kredit</option>
            </select>
        </form>

        <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
            <i class="bi bi-cart-plus"></i> Tambah Penjualan
        </a>
    </div>

    <div class="card p0">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th>No Faktur</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th class="num">Total (Rp)</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th style="text-align:center; width:100px">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPenjualan as $item)
                        <tr>
                            <td>{{ $daftarPenjualan->firstItem() + $loop->index }}</td>
                            <td class="kode">{{ $item->kode_penjualan }}</td>
                            <td class="nowrap">{{ $item->transaksi->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $item->pelanggan?->nama ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $item->is_kredit ? 'badge-kredit' : 'badge-tunai' }}">{{ $item->is_kredit ? 'Kredit' : 'Tunai' }}</span>
                            </td>
                            <td class="num">{{ number_format($item->transaksi->total, 0, ',', '.') }}</td>
                            <td class="nowrap">{{ $item->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $item->status === 'Lunas' ? 'badge-lunas' : 'badge-belum' }}">{{ $item->status }}</span>
                            </td>
                            <td>
                                <div class="aksi">
                                    <button type="button" class="btn btn-warning btn-sm" title="Lihat detail penjualan"
                                            onclick="bukaDetail('detail-{{ $item->id_transaksi }}')">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty">
                                    <i class="bi bi-cart3"></i>
                                    {{ ($cari || $metode) ? 'Penjualan tidak ditemukan.' : 'Belum ada penjualan. Klik "Tambah Penjualan" untuk memulai.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarPenjualan->hasPages())
            <div class="pager">{{ $daftarPenjualan->links('pagination::default') }}</div>
        @endif
    </div>

    {{-- ===== Popup detail penjualan (satu per baris) ===== --}}
    @foreach ($daftarPenjualan as $item)
        <div class="modal" id="detail-{{ $item->id_transaksi }}" onclick="if (event.target === this) tutupDetail()">
            <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="judul-{{ $item->id_transaksi }}">
                <div class="modal-head">
                    <div>
                        <h3 id="judul-{{ $item->id_transaksi }}">Detail Penjualan</h3>
                        <span class="kode">{{ $item->kode_penjualan }}</span>
                    </div>
                    <button type="button" class="modal-close" onclick="tutupDetail()" title="Tutup"><i class="bi bi-x-lg"></i></button>
                </div>

                <div class="modal-info">
                    <div><small>Tanggal</small><strong>{{ $item->transaksi->tanggal->locale('id')->translatedFormat('d F Y') }}</strong></div>
                    <div><small>Pelanggan</small><strong>{{ $item->pelanggan?->nama ?? '-' }}</strong></div>
                    <div><small>Metode</small><strong>{{ $item->is_kredit ? 'Kredit' : 'Tunai' }}</strong></div>
                    <div><small>Jatuh Tempo</small><strong>{{ $item->jatuh_tempo?->locale('id')->translatedFormat('d F Y') ?? '-' }}</strong></div>
                    <div><small>Status</small><strong>{{ $item->status }}</strong></div>
                    <div><small>Dicatat Oleh</small><strong>{{ $item->user?->nama ?? '-' }}</strong></div>
                </div>

                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Jenis Telur</th>
                                <th class="num">Jumlah</th>
                                <th class="num">Harga (Rp)</th>
                                <th class="num">Diskon (Rp)</th>
                                <th class="num">Subtotal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($item->detail as $d)
                                <tr>
                                    <td>{{ $d->telur?->jenis ?? $d->kode_telur }}</td>
                                    <td class="num">{{ number_format($d->jumlah, 0, ',', '.') }} {{ ucfirst($d->satuan ?? 'butir') }}</td>
                                    <td class="num">{{ number_format($d->harga, 0, ',', '.') }}</td>
                                    <td class="num">{{ number_format($d->nominal_diskon, 0, ',', '.') }}</td>
                                    <td class="num">{{ number_format($d->subtotal - $d->nominal_diskon, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="modal-total">
                                <td colspan="4">Total Bayar</td>
                                <td class="num">Rp {{ number_format($item->transaksi->total, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="modal-foot">
                    <button type="button" class="btn btn-light" onclick="tutupDetail()">Tutup</button>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('styles')
<style>
    .modal { display: none; position: fixed; inset: 0; z-index: 50; background: rgba(1,51,31,.45); padding: 40px 16px; overflow-y: auto; }
    .modal.buka { display: flex; align-items: flex-start; justify-content: center; }
    .modal-box { background: #fff; border-radius: var(--radius); width: 100%; max-width: 760px; box-shadow: 0 20px 50px rgba(0,0,0,.2); overflow: hidden; }
    .modal-head { display: flex; justify-content: space-between; align-items: flex-start; padding: 20px 22px; border-bottom: 1px solid var(--border); }
    .modal-head h3 { font-size: 19px; font-weight: 800; }
    .modal-close { background: none; border: none; font-size: 18px; cursor: pointer; color: var(--muted); padding: 4px; }
    .modal-close:hover { color: var(--danger); }
    .modal-info { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px 18px; padding: 18px 22px; }
    .modal-info small { display: block; color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: .05em; }
    .modal-info strong { font-size: 14px; }
    .modal-total td { font-weight: 800; background: var(--shell); }
    .modal .table th.num { text-align: right; }
    .modal-foot { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 22px; border-top: 1px solid var(--border); flex-wrap: wrap; }
    @media (max-width: 600px) { .modal-info { grid-template-columns: 1fr 1fr; } }
</style>
@endpush

@push('scripts')
<script>
    function bukaDetail(id) {
        document.getElementById(id).classList.add('buka');
        document.body.style.overflow = 'hidden';
    }
    function tutupDetail() {
        document.querySelectorAll('.modal.buka').forEach(m => m.classList.remove('buka'));
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupDetail(); });
</script>
@endpush