@csrf

<div class="card-clean">
    <h3 class="card-title" style="margin-bottom:16px;">Informasi Resep</h3>

    <div class="form-row cols-3">
        <div class="form-group">
            <label>Nomor Resep</label>
            <input type="text" class="form-control" value="{{ $prescription->nomor_resep ?? $nomorResep ?? 'Otomatis' }}" readonly>
            <div style="font-size:12px;color:var(--text-light);margin-top:4px;">Dibuat otomatis oleh sistem.</div>
        </div>
        <div class="form-group">
            <label for="tanggal_resep">Tanggal Resep</label>
            <input type="date" id="tanggal_resep" name="tanggal_resep" class="form-control"
                   value="{{ old('tanggal_resep', isset($prescription) ? $prescription->tanggal_resep->format('Y-m-d') : now()->toDateString()) }}">
            @error('tanggal_resep')<div class="invalid-text">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="doctor_id">Dokter <span style="color:var(--danger);">*</span></label>
            <select name="doctor_id" id="doctor_id" required class="form-select @error('doctor_id') is-invalid @enderror">
                <option value="">-- Pilih Dokter --</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}"
                            @selected(old('doctor_id', $prescription->doctor_id ?? '') == $doctor->id)>
                        {{ $doctor->nama }} (SIP: {{ $doctor->sip }})
                    </option>
                @endforeach
            </select>
            @error('doctor_id')<div class="invalid-text">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="card-clean">
    <h3 class="card-title" style="margin-bottom:16px;">Data Pasien</h3>

    <div class="form-row">
        <div class="form-group">
            <label for="patient_id">Pilih Pasien yang Sudah Ada (opsional)</label>
            <select name="patient_id" id="patient_id" class="form-select">
                <option value="">-- Pasien Baru --</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}"
                            @selected(old('patient_id', $prescription->patient_id ?? '') == $patient->id)>
                        {{ $patient->nama }} - {{ $patient->jenis_kelamin }} ({{ $patient->umur ?? '-' }} th)
                    </option>
                @endforeach
            </select>
            <div style="font-size:12px;color:var(--text-light);margin-top:4px;">Jika kosong, sistem akan membuat data pasien baru dari input di bawah.</div>
        </div>
    </div>

    <div class="form-row cols-2">
        <div class="form-group">
            <label for="patient_nama">Nama Pasien</label>
            <input type="text" id="patient_nama" name="patient_nama" class="form-control"
                   value="{{ old('patient_nama', $prescription->patient->nama ?? '') }}" placeholder="Nama lengkap pasien">
            @error('patient_nama')<div class="invalid-text">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="patient_umur">Umur</label>
            <input type="number" id="patient_umur" name="patient_umur" min="0" class="form-control"
                   value="{{ old('patient_umur', $prescription->patient->umur ?? '') }}" placeholder="Contoh: 32">
        </div>
    </div>

    <div class="form-row cols-2">
        <div class="form-group">
            <label for="patient_jenis_kelamin">Jenis Kelamin</label>
            <select id="patient_jenis_kelamin" name="patient_jenis_kelamin" class="form-select">
                <option value="">-- Pilih --</option>
                <option value="Laki-laki" @selected(old('patient_jenis_kelamin', $prescription->patient->jenis_kelamin ?? '') === 'Laki-laki')>Laki-laki</option>
                <option value="Perempuan" @selected(old('patient_jenis_kelamin', $prescription->patient->jenis_kelamin ?? '') === 'Perempuan')>Perempuan</option>
            </select>
            @error('patient_jenis_kelamin')<div class="invalid-text">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="patient_telepon">Nomor Telepon</label>
            <input type="text" id="patient_telepon" name="patient_telepon" class="form-control"
                   value="{{ old('patient_telepon', $prescription->patient->nomor_telepon ?? '') }}" placeholder="08xx xxxx xxxx">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="patient_alamat">Alamat Pasien</label>
            <textarea id="patient_alamat" name="patient_alamat" class="form-control" placeholder="Alamat lengkap">{{ old('patient_alamat', $prescription->patient->alamat ?? '') }}</textarea>
        </div>
    </div>
</div>

<div class="card-clean">
    <div class="card-header-row">
        <h3 class="card-title">Daftar Obat</h3>
        <button type="button" class="btn-secondary-clean btn-sm" id="addItemBtn">
            <i class="bi bi-plus-lg"></i> Tambah Obat
        </button>
    </div>

    <div id="items-container">
        @php
            $existing = old('items', isset($prescription) ? $prescription->items->map(fn($i)=>[
                'nama_obat' => $i->nama_obat,
                'bentuk_sediaan' => $i->bentuk_sediaan,
                'dosis' => $i->dosis,
                'jumlah' => $i->jumlah,
                'aturan_pakai' => $i->aturan_pakai,
            ])->toArray() : [['nama_obat'=>'','bentuk_sediaan'=>'','dosis'=>'','jumlah'=>'','aturan_pakai'=>'']]);
        @endphp
        @foreach ($existing as $i => $item)
            <div class="item-row">
                <div class="form-group">
                    <label>Nama Obat <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="items[{{ $i }}][nama_obat]" required class="form-control"
                           value="{{ $item['nama_obat'] }}" placeholder="Paracetamol 500 mg">
                </div>
                <div class="form-group">
                    <label>Sediaan</label>
                    <input type="text" name="items[{{ $i }}][bentuk_sediaan]" class="form-control"
                           value="{{ $item['bentuk_sediaan'] }}" placeholder="Tablet">
                </div>
                <div class="form-group">
                    <label>Dosis</label>
                    <input type="text" name="items[{{ $i }}][dosis]" class="form-control"
                           value="{{ $item['dosis'] }}" placeholder="500 mg">
                </div>
                <div class="form-group">
                    <label>Jumlah <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="items[{{ $i }}][jumlah]" required class="form-control"
                           value="{{ $item['jumlah'] }}" placeholder="10 tablet">
                </div>
                <div class="form-group">
                    <label>Aturan Pakai <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="items[{{ $i }}][aturan_pakai]" required class="form-control"
                           value="{{ $item['aturan_pakai'] }}" placeholder="3 x 1 sesudah makan">
                </div>
                <button type="button" class="btn-icon danger remove-item" title="Hapus">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endforeach
    </div>
    @error('items')<div class="invalid-text">{{ $message }}</div>@enderror
</div>

<div class="card-clean">
    <h3 class="card-title" style="margin-bottom:16px;">Catatan Tambahan</h3>
    <div class="form-group">
        <textarea name="catatan" class="form-control" placeholder="Catatan opsional untuk apoteker">{{ old('catatan', $prescription->catatan ?? '') }}</textarea>
    </div>

    <div style="display:flex;gap:10px;margin-top:10px;">
        <button type="submit" class="btn-primary-clean">
            <i class="bi bi-magic"></i> Generate Resep
        </button>
        <a href="{{ route('prescriptions.index') }}" class="btn-secondary-clean">Batal</a>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const container = document.getElementById('items-container');
    const addBtn = document.getElementById('addItemBtn');

    function reindex() {
        container.querySelectorAll('.item-row').forEach((row, index) => {
            row.querySelectorAll('input, select, textarea').forEach(el => {
                if (!el.name) return;
                el.name = el.name.replace(/items\[\d+\]/, `items[${index}]`);
            });
        });
    }

    function buildRow() {
        const index = container.querySelectorAll('.item-row').length;
        const row = document.createElement('div');
        row.className = 'item-row';
        row.innerHTML = `
            <div class="form-group">
                <label>Nama Obat <span style="color:var(--danger);">*</span></label>
                <input type="text" name="items[${index}][nama_obat]" required class="form-control" placeholder="Paracetamol 500 mg">
            </div>
            <div class="form-group">
                <label>Sediaan</label>
                <input type="text" name="items[${index}][bentuk_sediaan]" class="form-control" placeholder="Tablet">
            </div>
            <div class="form-group">
                <label>Dosis</label>
                <input type="text" name="items[${index}][dosis]" class="form-control" placeholder="500 mg">
            </div>
            <div class="form-group">
                <label>Jumlah <span style="color:var(--danger);">*</span></label>
                <input type="text" name="items[${index}][jumlah]" required class="form-control" placeholder="10 tablet">
            </div>
            <div class="form-group">
                <label>Aturan Pakai <span style="color:var(--danger);">*</span></label>
                <input type="text" name="items[${index}][aturan_pakai]" required class="form-control" placeholder="3 x 1 sesudah makan">
            </div>
            <button type="button" class="btn-icon danger remove-item" title="Hapus">
                <i class="bi bi-x-lg"></i>
            </button>
        `;
        container.appendChild(row);
    }

    addBtn.addEventListener('click', buildRow);

    container.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-item');
        if (!btn) return;
        const rows = container.querySelectorAll('.item-row');
        if (rows.length <= 1) {
            alert('Minimal 1 obat harus ada.');
            return;
        }
        btn.closest('.item-row').remove();
        reindex();
    });
})();
</script>
@endpush
