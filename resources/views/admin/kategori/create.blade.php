@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('judul_halaman', 'Tambah Kategori')

@section('content')
<div class="admin-card p-4" style="max-width:520px">
    <h1 class="h6 fw-semibold mb-3">Tambah Kategori Aroma</h1>
    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf
        @include('admin.kategori._form')
    </form>
</div>
@endsection
