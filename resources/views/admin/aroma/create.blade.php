@extends('layouts.admin')

@section('title', 'Tambah Aroma')
@section('judul_halaman', 'Tambah Aroma')

@section('content')
<div class="kartu-info p-4" style="max-width: 820px;">
    <form action="{{ route('admin.aroma.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.aroma._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-haura">Simpan Aroma</button>
            <a href="{{ route('admin.aroma.index') }}" class="btn btn-outline-haura">Batal</a>
        </div>
    </form>
</div>
@endsection
