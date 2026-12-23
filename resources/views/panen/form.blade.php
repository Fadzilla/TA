{{-- Form bersama untuk create & edit. Variabel: $panen (null saat tambah), $daftarTelur --}}
@php($panen = $panen ?? null)

@include('partials.form-style')

<div class="form-grid">
    <div class="field">
        <label class="lbl">Kode Panen</label>
        <div class="kode-auto">
            <i class="bi bi-lock-fill"></i>
            <strong>{{ $panen?->kode_panen ?? $kodeOtomatis }}</strong>
            <span class="tag">{{ $panen ? 'Tidak bisa diubah' : 'Otomatis' }}</span>
        </div>
    </div>

    <div class="field">
        <label class="lbl" for="tanggal">Tanggal Panen <span class="req">*</span></label>
        <input type="date" id="tanggal" name="tanggal" max="{{ now('Asia/Jakarta')->toDateString() }}"
               value="{{ old('tanggal', $panen?->tanggal?->toDateString() ?? now('Asia/Jakarta')->toDateString()) }}"
               class="@error('tanggal') is-invalid @enderror">
        @error('tanggal') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="lbl" for="kode_telur">Jenis Telur <span class="req">*</span></label>
        <select id="kode_telur" name="kode_telur" class="@error('kode_telur') is-invalid @enderror">
            <option value="">-- Pilih jenis telur --</option>
            @foreach ($daftarTelur as $telur)
                <option value="{{ $telur->kode_telur }}" @selected(old('kode_telur', $panen?->kode_telur) == $telur->kode_telur)>
                    {{ $telur->kode_telur }} - {{ $telur->jenis }}
                </option>
            @endforeach
        </select>
        @error('kode_telur') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label class="lbl" for="jumlah">Jumlah Panen (Butir) <span class="req">*</span></label>
        <input type="number" id="jumlah" name="jumlah" min="1"
               value="{{ old('jumlah', $panen?->jumlah) }}" placeholder="Contoh: 750"
               class="@error('jumlah') is-invalid @enderror">
        @error('jumlah') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <a href="{{ route('panen.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check2-circle"></i> {{ $panen ? 'Simpan Perubahan' : 'Simpan Panen' }}
    </button>
</div>