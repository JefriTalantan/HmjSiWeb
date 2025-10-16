@extends('layouts.app')

@section('content')
<h2>Tambah Anggota</h2>
<form action="{{ route('anggota.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
    @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
  </div>
  <div class="mb-3">
    <label class="form-label">NIM</label>
    <input type="text" name="nim" class="form-control" value="{{ old('nim') }}">
    @error('nim') <div class="text-danger">{{ $message }}</div> @enderror
  </div>
  <div class="mb-3">
    <label class="form-label">Jabatan</label>
    <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}">
  </div>
  <div class="mb-3">
    <label class="form-label">Foto (opsional)</label>
    <input type="file" name="foto" class="form-control">
    @error('foto') <div class="text-danger">{{ $message }}</div> @enderror
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
