@extends('layouts.app')

@section('title', 'Data Dokter')
@section('page_title', 'Data Dokter')
@section('page_subtitle', 'Kelola data dokter dan tanda tangan digital')

@section('content')
    <div class="card-clean">
        <div class="card-header-row">
            <h3 class="card-title">Daftar Dokter</h3>
            <a href="{{ route('doctors.create') }}" class="btn-primary-clean">
                <i class="bi bi-plus-lg"></i> Tambah Dokter
            </a>
        </div>

        @if ($doctors->isEmpty())
            <div class="empty-state">
                <i class="bi bi-person-x"></i>
                <div>Belum ada data dokter.</div>
            </div>
        @else
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Dokter</th>
                            <th>SIP</th>
                            <th>Alamat Praktik</th>
                            <th>Telepon</th>
                            <th>TTD</th>
                            <th>Status</th>
                            <th style="width:170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($doctors as $doctor)
                            <tr>
                                <td><strong>{{ $doctor->nama }}</strong></td>
                                <td>{{ $doctor->sip }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($doctor->alamat_praktik, 40) }}</td>
                                <td>{{ $doctor->nomor_telepon ?? '-' }}</td>
                                <td>
                                    @if ($doctor->tanda_tangan)
                                        <img src="{{ asset('storage/' . $doctor->tanda_tangan) }}" alt="TTD" style="height:32px;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($doctor->is_active)
                                        <span class="badge-clean success">Aktif</span>
                                    @else
                                        <span class="badge-clean warning">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('doctors.edit', $doctor) }}" class="btn-icon" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('doctors.destroy', $doctor) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus dokter ini?');">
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

            <div>{{ $doctors->links() }}</div>
        @endif
    </div>
@endsection
