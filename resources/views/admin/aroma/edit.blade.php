@extends('layouts.admin')

@section('title', 'Ubah Aroma')
@section('judul_halaman', 'Ubah Aroma')

@section('content')
<div class="kartu-info p-4" style="max-width: 820px;">
    <form action="{{ route('admin.aroma.update', $aroma) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.aroma._form', ['aroma' => $aroma])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-haura">Simpan Perubahan</button>
            <a href="{{ route('admin.aroma.index') }}" class="btn btn-outline-haura">Batal</a>
        </div>
    </form>
</div>
@endsection
