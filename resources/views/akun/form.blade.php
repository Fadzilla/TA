{{-- Form bersama untuk create & edit. Variabel: $akun (null saat tambah) --}}
@php($akun = $akun ?? null)

@push('styles')
<style>
    .form-wrap { max-width: 820px; }
    .breadcrumb { font-size: 13px; color: var(--muted); margin-bottom: 14px; }
    .breadcrumb a { color: var(--yolk-dark); font-weight: 600; }

    .page-heading { display: flex; align-items: center; gap: 14px; margin-bottom: 22px; }
    .page-heading .icon {
        width: 48px; height: 48px; border-radius: 12px;
        background: var(--yolk-soft); color: var(--yolk-dark);
        display: grid; place-items: center; font-size: 22px;
    }
    .page-heading h2 { font-size: 22px; font-weight: 800; }
    .page-heading p { font-size: 14px; color: var(--muted); }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 24px; }
    .form-grid .full { grid-column: 1 / -1; }

    .field label.lbl { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
    .req { color: var(--danger); }

    .input-icon { position: relative; }
    .input-icon > i {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--muted); pointer-events: none;
    }
    .field input[type="text"], .field select {
        width: 100%; height: 46px; padding: 0 14px 0 40px;
        font: inherit; font-size: 15px; color: var(--text);
        background: var(--shell); border: 1px solid var(--border); border-radius: 10px;
        transition: .15s;
    }
    .field input[type="text"]:focus, .field select:focus {
        outline: none; background: #fff; border-color: var(--yolk);
        box-shadow: 0 0 0 4px rgba(244,166,42,.18);
    }
    .field .is-invalid { border-color: var(--danger) !important; }
    .hint { font-size: 12px; color: var(--muted); margin-top: 5px; }
    .error { font-size: 13px; color: var(--danger); margin-top: 5px; }

    /* Pilihan Debit / Kredit */
    .radio-group { display: flex; gap: 12px; }
    .radio-card { flex: 1; position: relative; }
    .radio-card input { position: absolute; opacity: 0; }
    .radio-card span {
        display: flex; align-items: center; gap: 10px;
        height: 46px; padding: 0 16px; cursor: pointer;
        background: var(--shell); border: 1px solid var(--border); border-radius: 10px;
        font-weight: 600; transition: .15s;
    }
    .radio-card span:hover { border-color: var(--yolk); }
    .radio-card input:checked + span { background: var(--yolk-soft); border-color: var(--yolk); color: var(--yolk-dark); }
    .radio-card input:focus-visible + span { box-shadow: 0 0 0 4px rgba(244,166,42,.18); }

    /* Kode otomatis (hanya tampil, tidak bisa diketik) */
    .kode-auto {
        display: flex; align-items: center; gap: 10px;
        height: 46px; padding: 0 14px;
        background: var(--yolk-soft); border: 1px dashed var(--yolk); border-radius: 10px;
    }
    .kode-auto i { color: var(--yolk-dark); }
    .kode-auto strong { font-size: 17px; letter-spacing: .05em; color: var(--barn); }
    .kode-auto .tag {
        margin-left: auto; font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .05em; color: var(--yolk-dark);
    }

    .form-actions {
        display: flex; justify-content: flex-end; gap: 10px;
        margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--border);
    }

    @media (max-width: 700px) {
        .form-grid { grid-template-columns: 1fr; }
        .form-actions { flex-direction: column-reverse; }
        .form-actions .btn { width: 100%; }
    }
</style>
@endpush

<div class="form-grid">
    {{-- Jenis Akun --}}
    <div class="field">
        <label class="lbl" for="jenis_akun">Jenis Akun <span class="req">*</span></label>
        @if ($akun)
            {{-- Saat edit, jenis dikunci karena kode akun mengikuti jenis --}}
            <div class="kode-auto">
                <i class="bi bi-tags"></i>
                <strong style="font-size:15px; letter-spacing:0">{{ $akun->jenis_akun }}</strong>
                <span class="tag">Tidak bisa diubah</span>
            </div>
        @else
            <div class="input-icon">
                <i class="bi bi-tags"></i>
                <select id="jenis_akun" name="jenis_akun" class="@error('jenis_akun') is-invalid @enderror">
                    <option value="">-- Pilih Jenis Akun --</option>
                    @foreach (array_keys(\App\Models\Akun::HEADER) as $j)
                        <option value="{{ $j }}" @selected(old('jenis_akun') == $j)>
                            {{ \App\Models\Akun::HEADER[$j] }} - {{ $j }}
                        </option>
                    @endforeach
                </select>
            </div>
            @error('jenis_akun') <div class="error">{{ $message }}</div> @enderror
        @endif
    </div>

    {{-- Kode Akun (otomatis, mengikuti jenis) --}}
    <div class="field">
        <label class="lbl">Kode Akun</label>
        <div class="kode-auto">
            <i class="bi bi-lock-fill"></i>
            <strong id="kodePreview">{{ $akun?->kode_akun ?? '---' }}</strong>
            <span class="tag" id="kodeTag">{{ $akun ? 'Tidak bisa diubah' : 'Pilih jenis dulu' }}</span>
        </div>
    </div>

    {{-- Nama Akun --}}
    <div class="field full">
        <label class="lbl" for="nama_akun">Nama Akun <span class="req">*</span></label>
        <div class="input-icon">
            <i class="bi bi-pencil"></i>
            <input type="text" id="nama_akun" name="nama_akun"
                   value="{{ old('nama_akun', $akun?->nama_akun) }}" placeholder="Contoh: Kas, Penjualan Telur, Piutang Usaha"
                   class="@error('nama_akun') is-invalid @enderror">
        </div>
        @error('nama_akun') <div class="error">{{ $message }}</div> @enderror
    </div>

    {{-- Posisi Nominal --}}
    <div class="field full">
        <label class="lbl">Posisi Nominal <span class="req">*</span></label>
        <div class="radio-group">
            <label class="radio-card">
                <input type="radio" name="posisi_nominal" value="Debit" @checked(old('posisi_nominal', $akun?->posisi_nominal) == 'Debit')>
                <span><i class="bi bi-arrow-down-left-circle"></i> Debit</span>
            </label>
            <label class="radio-card">
                <input type="radio" name="posisi_nominal" value="Kredit" @checked(old('posisi_nominal', $akun?->posisi_nominal) == 'Kredit')>
                <span><i class="bi bi-arrow-up-right-circle"></i> Kredit</span>
            </label>
        </div>
        @error('posisi_nominal') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <a href="{{ route('akun.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2-circle"></i> {{ $akun ? 'Simpan Perubahan' : 'Simpan Akun' }}
    </button>
</div>

@unless ($akun)
    @push('scripts')
    <script>
        (function () {
            const kodeOtomatis = @json($kodeOtomatis);
            const select  = document.getElementById('jenis_akun');
            const preview = document.getElementById('kodePreview');
            const tag     = document.getElementById('kodeTag');

            function tampilkanKode() {
                const kode = kodeOtomatis[select.value];
                preview.textContent = kode ?? '---';
                tag.textContent = kode ? 'Otomatis' : 'Pilih jenis dulu';
            }

            select.addEventListener('change', tampilkanKode);
            tampilkanKode();
        })();
    </script>
    @endpush
@endunless