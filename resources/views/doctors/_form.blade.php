@csrf
<div class="form-row cols-2">
    <div class="form-group">
        <label for="nama">Nama Dokter <span style="color:var(--danger);">*</span></label>
        <input type="text" id="nama" name="nama" required
               class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $doctor->nama ?? '') }}" placeholder="dr. Ahmad Pratama">
        @error('nama')<div class="invalid-text">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label for="sip">Nomor SIP <span style="color:var(--danger);">*</span></label>
        <input type="text" id="sip" name="sip" required
               class="form-control @error('sip') is-invalid @enderror"
               value="{{ old('sip', $doctor->sip ?? '') }}" placeholder="1234567890">
        @error('sip')<div class="invalid-text">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="alamat_praktik">Alamat Praktik <span style="color:var(--danger);">*</span></label>
        <textarea id="alamat_praktik" name="alamat_praktik" required
                  class="form-control @error('alamat_praktik') is-invalid @enderror"
                  placeholder="Jl. Contoh No. 123, Bandung">{{ old('alamat_praktik', $doctor->alamat_praktik ?? '') }}</textarea>
        @error('alamat_praktik')<div class="invalid-text">{{ $message }}</div>@enderror
    </div>
</div>

<div class="form-row cols-2">
    <div class="form-group">
        <label for="nomor_telepon">Nomor Telepon</label>
        <input type="text" id="nomor_telepon" name="nomor_telepon"
               class="form-control"
               value="{{ old('nomor_telepon', $doctor->nomor_telepon ?? '') }}" placeholder="(022) 1234567">
    </div>
    <div class="form-group">
        <label for="is_active">Status</label>
        <select name="is_active" id="is_active" class="form-select">
            <option value="1" @selected(old('is_active', $doctor->is_active ?? true))>Aktif</option>
            <option value="0" @selected(! old('is_active', $doctor->is_active ?? true))>Nonaktif</option>
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="tanda_tangan">Tanda Tangan Digital (PNG/JPG, maks 2MB)</label>
        <input type="file" id="tanda_tangan" name="tanda_tangan" accept="image/png,image/jpeg"
               class="form-control @error('tanda_tangan') is-invalid @enderror">
        @error('tanda_tangan')<div class="invalid-text">{{ $message }}</div>@enderror

        @if (isset($doctor) && $doctor->tanda_tangan)
            <div class="signature-preview">
                <div style="font-size:12px;color:var(--text-light);margin-bottom:6px;">Tanda tangan saat ini</div>
                <img src="{{ asset('storage/' . $doctor->tanda_tangan) }}" alt="TTD">
            </div>
        @endif
    </div>
</div>

<div style="display:flex;gap:10px;margin-top:20px;">
    <button type="submit" class="btn-primary-clean">
        <i class="bi bi-check-lg"></i> Simpan
    </button>
    <a href="{{ route('doctors.index') }}" class="btn-secondary-clean">Batal</a>
</div>
