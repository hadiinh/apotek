@php
    $bulanIndo = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $tgl = $prescription->tanggal_resep;
    $tanggalIndo = $tgl->day . ' ' . $bulanIndo[(int) $tgl->month] . ' ' . $tgl->year;
@endphp

<div class="resep-preview">
    <div class="resep-header">
        <h2 class="clinic-name">APOTEK ZAID FARMA</h2>
        <div class="clinic-info">Jl. Melong IV, Melong, Kec. Cimahi Sel., Kota Cimahi, Jawa Barat 40534</div>
        <div class="clinic-info">Telp: +62852-2010-4499</div>
    </div>

    <div class="resep-doctor">
        <div><strong>Nama Dokter</strong> : {{ $prescription->doctor->nama }}</div>
        <div><strong>SIP</strong> : {{ $prescription->doctor->sip }}</div>
        <div><strong>Alamat Praktik</strong> : {{ $prescription->doctor->alamat_praktik }}</div>
        @if ($prescription->doctor->nomor_telepon)
            <div><strong>Telepon</strong> : {{ $prescription->doctor->nomor_telepon }}</div>
        @endif
    </div>

    <div class="resep-title">RESEP DOKTER</div>

    <div class="resep-meta">
        <div><strong>No Resep</strong> : {{ $prescription->nomor_resep }}</div>
        <div><strong>Tanggal</strong> : {{ $tanggalIndo }}</div>
    </div>

    <div class="resep-patient">
        <div><strong>Nama Pasien</strong> : {{ $prescription->patient->nama }}</div>
        <div><strong>Umur</strong> : {{ $prescription->patient->umur ? $prescription->patient->umur . ' tahun' : '-' }}</div>
        <div><strong>Jenis Kelamin</strong> : {{ $prescription->patient->jenis_kelamin }}</div>
        <div><strong>Alamat</strong> : {{ $prescription->patient->alamat ?? '-' }}</div>
    </div>

    <div class="resep-r">R/</div>

    <ol class="resep-items" style="padding-left:22px;list-style:decimal;">
        @foreach ($prescription->items as $item)
            <li>
                <div class="resep-item-name">
                    {{ $item->nama_obat }}
                    @if ($item->bentuk_sediaan) - {{ $item->bentuk_sediaan }} @endif
                    @if ($item->dosis) {{ $item->dosis }} @endif
                </div>
                <div>No. {{ $item->jumlah }}</div>
                <div class="resep-item-rule">S: {{ $item->aturan_pakai }}</div>
            </li>
        @endforeach
    </ol>

    @if ($prescription->catatan)
        <div style="margin-top:18px;font-size:13px;">
            <strong>Catatan:</strong> {{ $prescription->catatan }}
        </div>
    @endif

    <div class="resep-signature">
        <div class="city-date">Bandung, {{ $tanggalIndo }}</div>
        <div class="role">Dokter Pemeriksa</div>
        @if ($prescription->doctor->tanda_tangan)
            <img src="{{ $signatureUrl ?? asset('storage/' . $prescription->doctor->tanda_tangan) }}" alt="TTD" class="sig-img">
        @else
            <div style="height:64px;"></div>
        @endif
        <div class="doctor-name">{{ $prescription->doctor->nama }}</div>
        <div class="doctor-sip">SIP. {{ $prescription->doctor->sip }}</div>
    </div>
</div>
