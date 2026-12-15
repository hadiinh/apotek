@extends('layouts.app')

@section('title', 'Edit Resep')
@section('page_title', 'Edit Resep')
@section('page_subtitle', 'Perbarui data resep ' . $prescription->nomor_resep)

@section('content')
    <form action="{{ route('prescriptions.update', $prescription) }}" method="POST">
        @method('PUT')
        @include('prescriptions._form')
    </form>
@endsection
