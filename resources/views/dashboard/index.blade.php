@extends('layouts.app')

@section('title', 'Dashboard - Apotek Sehat Indonesia')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan aktivitas resep apotek hari ini')

@section('content')
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-file-medical"></i></div>
            <div>
                <p class="stat-label">Total Resep</p>
                <p class="stat-value">{{ number_format($totalResep) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon success"><i class="bi bi-calendar-check"></i></div>
            <div>
                <p class="stat-label">Resep Hari Ini</p>
                <p class="stat-value">{{ number_format($resepHariIni) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon warning"><i class="bi bi-people"></i></div>
            <div>
                <p class="stat-label">Jumlah Pasien</p>
                <p class="stat-value">{{ number_format($totalPasien) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon danger"><i class="bi bi-person-badge"></i></div>
            <div>
                <p class="stat-label">Jumlah Dokter</p>
                <p class="stat-value">{{ number_format($totalDokter) }}</p>
            </div>
        </div>
    </div>

    <div class="card-clean">
        <div class="card-header-row">
            <h3 class="card-title">Aksi Cepat</h3>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:12px;">
            <a href="{{ route('prescriptions.create') }}" class="btn-primary-clean">
                <i class="bi bi-plus-lg"></i> Buat Resep Baru
            </a>
            <a href="{{ route('prescriptions.index') }}" class="btn-secondary-clean">
                <i class="bi bi-list-ul"></i> Lihat Daftar Resep
            </a>
            <a href="{{ route('doctors.index') }}" class="btn-secondary-clean">
                <i class="bi bi-person-badge"></i> Kelola Dokter
            </a>
        </div>
    </div>

    <div class="card-clean">
        <div class="card-header-row">
            <h3 class="card-title">Resep Terbaru</h3>
            <a href="{{ route('prescriptions.index') }}" class="btn-secondary-clean btn-sm">Lihat Semua</a>
        </div>

        @if ($recent->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <div>Belum ada resep tercatat.</div>
                <a href="{{ route('prescriptions.create') }}" class="btn-primary-clean btn-sm" style="margin-top:12px;">
                    <i class="bi bi-plus-lg"></i> Buat Resep Pertama
                </a>
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No Resep</th>
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recent as $resep)
                            <tr>
                                <td><strong>{{ $resep->nomor_resep }}</strong></td>
                                <td>{{ $resep->tanggal_resep->format('d M Y') }}</td>
                                <td>{{ $resep->patient->nama ?? '-' }}</td>
                                <td>{{ $resep->doctor->nama ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('prescriptions.show', $resep) }}" class="btn-secondary-clean btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
