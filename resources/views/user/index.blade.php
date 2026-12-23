@extends('app')

@section('title', 'Data User')
@section('page_title', 'Master Data User')
@section('page_subtitle', 'Daftar pengguna yang terdaftar lewat halaman register')

@push('styles')
<style>
    .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
    .search { position: relative; flex: 1; max-width: 360px; }
    .search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); }
    .search input {
        width: 100%; height: 42px; padding: 0 14px 0 40px;
        font: inherit; font-size: 14px; color: var(--text);
        background: #fff; border: 1px solid var(--border); border-radius: 10px;
    }
    .search input:focus { outline: none; border-color: var(--yolk); box-shadow: 0 0 0 4px rgba(244,166,42,.18); }

    .info-reg { font-size: 13px; color: var(--muted); display: flex; align-items: center; gap: 6px; }
    .info-reg i { color: var(--yolk-dark); }

    .card.p0 { padding: 0; overflow: hidden; max-width: 960px; }
    .table-wrap { overflow-x: auto; }
    .kode { font-weight: 700; color: var(--yolk-dark); white-space: nowrap; }

    .usr { display: flex; align-items: center; gap: 10px; font-weight: 600; }
    .usr-avatar {
        width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
        background: var(--barn); color: var(--yolk);
        display: grid; place-items: center; font-weight: 800; font-size: 14px;
    }
    .uname { font-family: ui-monospace, Consolas, monospace; font-size: 14px; color: var(--barn-2); }
    .pw { letter-spacing: 3px; color: var(--muted); }
    .anda { margin-left: 6px; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px; background: var(--yolk-soft); color: var(--yolk-dark); }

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

@section('content')
    @if (session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
    @endif

    <div class="toolbar">
        <form action="{{ route('user.index') }}" method="GET" class="search">
            <i class="bi bi-search"></i>
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari kode, nama, atau username...">
        </form>

        <div class="info-reg">
            <i class="bi bi-info-circle"></i> User baru ditambahkan lewat halaman Register
        </div>
    </div>

    <div class="card p0">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th style="width:130px">Kode User</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Password</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarUser as $item)
                        <tr>
                            <td>{{ $daftarUser->firstItem() + $loop->index }}</td>
                            <td class="kode">{{ $item->kode_user }}</td>
                            <td>
                                <div class="usr">
                                    <div class="usr-avatar">{{ strtoupper(substr($item->nama, 0, 1)) }}</div>
                                    {{ $item->nama }}
                                    @if (auth()->id() === $item->kode_user)
                                        <span class="anda">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td class="uname">{{ $item->username }}</td>
                            <td class="pw">••••••••</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <i class="bi bi-person-badge"></i>
                                    {{ $cari ? 'User tidak ditemukan.' : 'Belum ada user. User baru akan muncul di sini setelah mendaftar lewat halaman Register.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarUser->hasPages())
            <div class="pager">{{ $daftarUser->links('pagination::default') }}</div>
        @endif
    </div>
@endsection