{{-- Gaya bersama halaman daftar transaksi (toolbar, tabel, pagination) --}}
@push('styles')
<style>
    .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
    .filters { display: flex; gap: 10px; flex: 1; flex-wrap: wrap; }
    .search { position: relative; flex: 1; max-width: 360px; min-width: 200px; }
    .search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); }
    .search input, .filters select, .filters input[type="date"] {
        width: 100%; height: 42px; padding: 0 14px 0 40px;
        font: inherit; font-size: 14px; color: var(--text);
        background: #fff; border: 1px solid var(--border); border-radius: 10px;
    }
    .filters select, .filters input[type="date"] { width: auto; padding: 0 12px; }
    .search input:focus, .filters select:focus, .filters input:focus { outline: none; border-color: var(--yolk); box-shadow: 0 0 0 4px rgba(244,166,42,.18); }

    .card.p0 { padding: 0; overflow: hidden; }
    .table-wrap { overflow-x: auto; }
    .kode { font-weight: 700; color: var(--yolk-dark); white-space: nowrap; }
    .num { text-align: right; white-space: nowrap; }
    .nowrap { white-space: nowrap; }

    .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .badge-tunai  { background: var(--yolk-soft); color: var(--yolk-dark); }
    .badge-kredit { background: #FFF4D1; color: #8A6400; }
    .badge-lunas  { background: #E9F3E3; color: #356A25; }
    .badge-belum  { background: #FBE4E1; color: var(--danger); }

    .aksi { display: flex; gap: 6px; justify-content: center; }
    .aksi form { margin: 0; }

    .empty { text-align: center; padding: 48px 20px; color: var(--muted); }
    .empty i { font-size: 40px; color: var(--yolk); display: block; margin-bottom: 10px; }

    .pager { padding: 16px 20px; border-top: 1px solid var(--border); }
    .pager nav > div:first-child { display: none; }
    .pager .pagination, .pager nav ul { display: flex; gap: 6px; list-style: none; flex-wrap: wrap; }
    .pager li > a, .pager li > span {
        display: inline-flex; min-width: 36px; height: 36px; padding: 0 10px;
        align-items: center; justify-content: center;
        border: 1px solid var(--border); border-radius: 8px; font-size: 14px; background: #fff;
    }
    .pager li.active > span { background: var(--yolk); border-color: var(--yolk); color: var(--barn); font-weight: 700; }
    .pager li.disabled > span { color: #c9bfae; }
</style>
@endpush
