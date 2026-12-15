@extends('layouts.admin')

@section('title', 'Tambah Botol')
@section('judul_halaman', 'Tambah Botol')

@section('content')
<div class="kartu-info p-4" style="max-width: 600px;">
    <form action="{{ route('admin.botol.store') }}" method="POST">
        @csrf
        @include('admin.botol._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-haura">Simpan Botol</button>
            <a href="{{ route('admin.botol.index') }}" class="btn btn-outline-haura">Batal</a>
        </div>
    </form>
</div>
@endsection
