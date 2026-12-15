@extends('layouts.app')

@section('title', 'Buat Resep Baru')
@section('page_title', 'Buat Resep Baru')
@section('page_subtitle', 'Input data pasien dan obat untuk menghasilkan resep dokter')

@section('content')
    <form action="{{ route('prescriptions.store') }}" method="POST">
        @include('prescriptions._form')
    </form>
@endsection
