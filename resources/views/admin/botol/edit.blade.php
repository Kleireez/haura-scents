@extends('layouts.admin')

@section('title', 'Ubah Botol')
@section('judul_halaman', 'Ubah Botol')

@section('content')
<div class="kartu-info p-4" style="max-width: 600px;">
    <form action="{{ route('admin.botol.update', $botol) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.botol._form', ['botol' => $botol])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-haura">Simpan Perubahan</button>
            <a href="{{ route('admin.botol.index') }}" class="btn btn-outline-haura">Batal</a>
        </div>
    </form>
</div>
@endsection
