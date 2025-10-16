@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit Data Anggota</h4>
                    <a href="{{ route('anggota.index') }}" class="btn btn-light btn-sm">
                        ← Kembali
                    </a>
                </div>

                <div class="card-body">
                    {{-- Form Edit Anggota --}}
                    <form action="{{ route('anggota.update', $anggota) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $anggota->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NIM --}}
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" name="nim" id="nim" class="form-control @error('nim') is-invalid @enderror"
                                   value="{{ old('nim', $anggota->nim) }}" required>
                            @error('nim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jabatan --}}
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" name="jabatan" id="jabatan" class="form-control @error('jabatan') is-invalid @enderror"
                                   value="{{ old('jabatan', $anggota->jabatan) }}">
                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Foto --}}
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto</label><br>

                            @if ($anggota->foto)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $anggota->foto) }}" alt="Foto Anggota" width="100" class="rounded">
                                </div>
                            @endif

                            <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>

                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
