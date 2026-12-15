@extends('layouts.app')

@section('title', 'Daftar Resep')
@section('page_title', 'Daftar Resep')
@section('page_subtitle', 'Riwayat seluruh resep yang pernah dibuat')

@section('content')
    <div class="card-clean">
        <div class="card-header-row">
            <h3 class="card-title">Riwayat Resep</h3>
            <a href="{{ route('prescriptions.create') }}" class="btn-primary-clean">
                <i class="bi bi-plus-lg"></i> Buat Resep Baru
            </a>
        </div>

        <form method="GET" action="{{ route('prescriptions.index') }}" style="display:flex;gap:10px;margin-bottom:18px;">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="Cari nomor resep, nama pasien, atau nama dokter..." style="max-width:420px;">
            <button class="btn-secondary-clean" type="submit"><i class="bi bi-search"></i> Cari</button>
            @if (request('search'))
                <a href="{{ route('prescriptions.index') }}" class="btn-secondary-clean">Reset</a>
            @endif
        </form>

        @if ($prescriptions->isEmpty())
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <div>Belum ada data resep.</div>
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
                            <th>Item Obat</th>
                            <th style="width:220px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($prescriptions as $resep)
                            <tr>
                                <td><strong>{{ $resep->nomor_resep }}</strong></td>
                                <td>{{ $resep->tanggal_resep->format('d M Y') }}</td>
                                <td>{{ $resep->patient->nama ?? '-' }}</td>
                                <td>{{ $resep->doctor->nama ?? '-' }}</td>
                                <td><span class="badge-clean">{{ $resep->items_count ?? $resep->items()->count() }} item</span></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('prescriptions.show', $resep) }}" class="btn-icon" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('prescriptions.print', $resep) }}" target="_blank" class="btn-icon" title="Cetak">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <a href="{{ route('prescriptions.pdf', $resep) }}" class="btn-icon" title="PDF">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                        <a href="{{ route('prescriptions.edit', $resep) }}" class="btn-icon" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('prescriptions.destroy', $resep) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus resep ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>{{ $prescriptions->links() }}</div>
        @endif
    </div>
@endsection
