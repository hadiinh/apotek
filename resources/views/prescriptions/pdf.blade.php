@php
    $bulanIndo = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $tgl = $prescription->tanggal_resep;
    $tanggalIndo = $tgl->day . ' ' . $bulanIndo[(int) $tgl->month] . ' ' . $tgl->year;

    $signaturePath = null;
    if ($prescription->doctor->tanda_tangan) {
        $candidate = storage_path('app/public/' . $prescription->doctor->tanda_tangan);
        if (file_exists($candidate)) {
            $signaturePath = $candidate;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resep {{ $prescription->nomor_resep }}</title>
    <style>
        @page { margin: 14mm 12mm; }
        body {
            font-family: 'DejaVu Serif', serif;
            color: #2C2F33;
            font-size: 10px;
            line-height: 1.45;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2C2F33;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }
        .clinic-name {
            font-size: 14px;
            font-weight: 700;
            margin: 0;
        }
        .clinic-info {
            font-size: 9px;
            margin: 1px 0;
        }
        .doctor-info, .patient-info {
            margin-bottom: 8px;
        }
        .doctor-info div, .patient-info div {
            margin: 1px 0;
        }
        .title {
            text-align: center;
            font-weight: 700;
            font-size: 13px;
            margin: 10px 0 6px;
            letter-spacing: 1px;
        }
        .meta {
            margin-bottom: 8px;
        }
        .meta table { width: 100%; }
        .meta td { padding: 1px 0; }
        .r-symbol {
            font-size: 20px;
            font-weight: 700;
            margin: 6px 0 4px;
        }
        .items { padding-left: 16px; margin: 0 0 16px; }
        .items li { padding: 3px 0 4px; }
        .item-name { font-weight: 700; }
        .item-rule { font-style: italic; margin-left: 12px; font-size: 9px; }
        .sig-block {
            margin-top: 18px;
            text-align: right;
        }
        .sig-img { height: 55px; margin: 3px 0; }
        .doctor-name { font-weight: 700; margin-top: 3px; }
        .doctor-sip { font-size: 9px; }
        .note {
            margin-top: 10px;
            font-size: 9px;
            border-top: 1px dashed #B8BCC2;
            padding-top: 6px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="clinic-name">APOTEK ZAID FARMA</h1>
        <div class="clinic-info">Jl. Melong IV, Melong, Kec. Cimahi Sel., Kota Cimahi, Jawa Barat 40534</div>
        <div class="clinic-info">Telp: +62852-2010-4499</div>
    </div>

    <div class="doctor-info">
        <div><strong>Nama Dokter</strong> : {{ $prescription->doctor->nama }}</div>
        <div><strong>SIP</strong> : {{ $prescription->doctor->sip }}</div>
        <div><strong>Alamat Praktik</strong> : {{ $prescription->doctor->alamat_praktik }}</div>
        @if ($prescription->doctor->nomor_telepon)
            <div><strong>Telepon</strong> : {{ $prescription->doctor->nomor_telepon }}</div>
        @endif
    </div>

    <div class="title">RESEP DOKTER</div>

    <div class="meta">
        <table>
            <tr>
                <td><strong>No Resep</strong> : {{ $prescription->nomor_resep }}</td>
                <td style="text-align:right;"><strong>Tanggal</strong> : {{ $tanggalIndo }}</td>
            </tr>
        </table>
    </div>

    <div class="patient-info">
        <div><strong>Nama Pasien</strong> : {{ $prescription->patient->nama }}</div>
        <div><strong>Umur</strong> : {{ $prescription->patient->umur ? $prescription->patient->umur . ' tahun' : '-' }}</div>
        <div><strong>Jenis Kelamin</strong> : {{ $prescription->patient->jenis_kelamin }}</div>
        <div><strong>Alamat</strong> : {{ $prescription->patient->alamat ?? '-' }}</div>
    </div>

    <div class="r-symbol">R/</div>

    <ol class="items">
        @foreach ($prescription->items as $item)
            <li>
                <div class="item-name">
                    {{ $item->nama_obat }}
                    @if ($item->bentuk_sediaan) - {{ $item->bentuk_sediaan }} @endif
                    @if ($item->dosis) {{ $item->dosis }} @endif
                </div>
                <div>No. {{ $item->jumlah }}</div>
                <div class="item-rule">S: {{ $item->aturan_pakai }}</div>
            </li>
        @endforeach
    </ol>

    @if ($prescription->catatan)
        <div class="note"><strong>Catatan:</strong> {{ $prescription->catatan }}</div>
    @endif

    <div class="sig-block">
        <div>Bandung, {{ $tanggalIndo }}</div>
        <div>Dokter Pemeriksa</div>
        @if ($signaturePath)
            <img src="{{ $signaturePath }}" alt="TTD" class="sig-img">
        @else
            <div style="height:64px;"></div>
        @endif
        <div class="doctor-name">{{ $prescription->doctor->nama }}</div>
        <div class="doctor-sip">SIP. {{ $prescription->doctor->sip }}</div>
    </div>
</body>
</html>
