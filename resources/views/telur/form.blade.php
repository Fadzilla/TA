{{-- Form bersama untuk create & edit. Variabel: $telur (null saat tambah) --}}
@php($telur = $telur ?? null)

@push('styles')
<style>
    .form-wrap { max-width: 720px; }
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

    .form-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }

    /* Pilihan jenis telur */
    .chips { display: flex; gap: 8px; flex-wrap: wrap; }
    .chip { position: relative; }
    .chip input { position: absolute; opacity: 0; }
    .chip span {
        display: inline-flex; align-items: center;
        height: 42px; padding: 0 20px; cursor: pointer;
        background: var(--shell); border: 1px solid var(--border); border-radius: 999px;
        font-weight: 600; font-size: 14px; transition: .15s;
    }
    .chip span:hover { border-color: var(--yolk); }
    .chip input:checked + span { background: var(--yolk); border-color: var(--yolk); color: var(--barn); }
    .chip input:focus-visible + span { box-shadow: 0 0 0 4px rgba(244,166,42,.25); }

    .field label.lbl { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
    .req { color: var(--danger); }

    .input-icon { position: relative; }
    .input-icon > i {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--muted); pointer-events: none;
    }
    .field input[type="text"] {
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
    {{-- Kode Telur (otomatis) --}}
    <div class="field">
        <label class="lbl">Kode Telur</label>
        <div class="kode-auto">
            <i class="bi bi-lock-fill"></i>
            <strong>{{ $telur?->kode_telur ?? $kodeOtomatis }}</strong>
            <span class="tag">{{ $telur ? 'Tidak bisa diubah' : 'Otomatis' }}</span>
        </div>
    </div>

        {{-- Jenis --}}
    <div class="field">
        <label class="lbl" for="jenis">Jenis Telur <span class="req">*</span></label>
        <div class="input-icon">
            <i class="bi bi-egg"></i>
            <input type="text" id="jenis" name="jenis" maxlength="50" autocomplete="off"
                   value="{{ old('jenis', $telur?->jenis) }}" placeholder="Contoh: Super"
                   class="@error('jenis') is-invalid @enderror">
        </div>
        @error('jenis')
            <div class="error">{{ $message }}</div>
        @else
            <div class="hint">Ketik nama jenis telur, misalnya Super, Remban, Bujang, Putih.</div>
        @enderror
    </div>

<div class="form-actions">
    <a href="{{ route('telur.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2-circle"></i> {{ $telur ? 'Simpan Perubahan' : 'Simpan Telur' }}
    </button>
</div>