@extends('layouts.app')

@section('title', 'Tambah Dokter')
@section('page_title', 'Tambah Dokter')
@section('page_subtitle', 'Tambahkan data dokter baru beserta tanda tangan digital')

@section('content')
    <div class="card-clean" style="max-width:900px;">
        <form action="{{ route('doctors.store') }}" method="POST" enctype="multipart/form-data">
            @include('doctors._form')
        </form>
    </div>
@endsection
