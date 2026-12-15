@extends('layouts.admin')

@section('title', 'Ubah Kategori')
@section('judul_halaman', 'Ubah Kategori')

@section('content')
<div class="admin-card p-4" style="max-width:520px">
    <h1 class="h6 fw-semibold mb-3">Ubah Kategori Aroma</h1>
    <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.kategori._form')
    </form>
</div>
@endsection
