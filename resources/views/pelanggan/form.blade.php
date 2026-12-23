{{-- Form bersama untuk create & edit. Variabel: $pelanggan (null saat tambah) --}}
@php($pelanggan = $pelanggan ?? null)

@push('styles')
<style>
    .form-wrap { max-width: 760px; }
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
    .field input[type="text"], .field input[type="tel"] {
        width: 100%; height: 46px; padding: 0 14px 0 40px;
        font: inherit; font-size: 15px; color: var(--text);
        background: var(--shell); border: 1px solid var(--border); border-radius: 10px;
        transition: .15s;
    }
    .field input:focus {
        outline: none; background: #fff; border-color: var(--yolk);
        box-shadow: 0 0 0 4px rgba(244,166,42,.18);
    }
    .field .is-invalid { border-color: var(--danger) !important; }
    .hint { font-size: 12px; color: var(--muted); margin-top: 5px; }
    .error { font-size: 13px; color: var(--danger); margin-top: 5px; }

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
    {{-- Kode Pelanggan (otomatis) --}}
    <div class="field">
        <label class="lbl">Kode Pelanggan</label>
        <div class="kode-auto">
            <i class="bi bi-lock-fill"></i>
            <strong>{{ $pelanggan?->kode_pelanggan ?? $kodeOtomatis }}</strong>
            <span class="tag">{{ $pelanggan ? 'Tidak bisa diubah' : 'Otomatis' }}</span>
        </div>
    </div>

    {{-- No HP --}}
    <div class="field">
        <label class="lbl" for="no_hp">No HP / WhatsApp <span class="req">*</span></label>
        <div class="input-icon">
            <i class="bi bi-telephone"></i>
            <input type="tel" id="no_hp" name="no_hp"
                   value="{{ old('no_hp', $pelanggan?->no_hp) }}" placeholder="Contoh: 081263692550"
                   class="@error('no_hp') is-invalid @enderror">
        </div>
        @error('no_hp') <div class="error">{{ $message }}</div> @enderror
    </div>

    {{-- Nama --}}
    <div class="field full">
        <label class="lbl" for="nama">Nama Pelanggan <span class="req">*</span></label>
        <div class="input-icon">
            <i class="bi bi-person"></i>
            <input type="text" id="nama" name="nama"
                   value="{{ old('nama', $pelanggan?->nama) }}" placeholder="Contoh: Toko Sumber Rezeki"
                   class="@error('nama') is-invalid @enderror">
        </div>
        @error('nama') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <a href="{{ route('pelanggan.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2-circle"></i> {{ $pelanggan ? 'Simpan Perubahan' : 'Simpan Pelanggan' }}
    </button>
</div>