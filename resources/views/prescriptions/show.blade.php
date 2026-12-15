@extends('layouts.app')

@section('title', 'Resep ' . $prescription->nomor_resep)
@section('page_title', 'Detail Resep')
@section('page_subtitle', 'Pratinjau resep ' . $prescription->nomor_resep)

@section('content')
    <div class="no-print" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
        <a href="{{ route('prescriptions.print', $prescription) }}" target="_blank" class="btn-primary-clean">
            <i class="bi bi-printer"></i> Cetak Resep
        </a>
        <a href="{{ route('prescriptions.pdf', $prescription) }}" class="btn-secondary-clean">
            <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
        </a>
        <a href="{{ route('prescriptions.edit', $prescription) }}" class="btn-secondary-clean">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('prescriptions.index') }}" class="btn-secondary-clean">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @include('prescriptions._resep_template')
@endsection
