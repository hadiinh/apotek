@extends('layouts.app')

@section('title', 'Edit Dokter')
@section('page_title', 'Edit Dokter')
@section('page_subtitle', 'Perbarui data dokter')

@section('content')
    <div class="card-clean" style="max-width:900px;">
        <form action="{{ route('doctors.update', $doctor) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('doctors._form')
        </form>
    </div>
@endsection
