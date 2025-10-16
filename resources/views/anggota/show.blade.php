@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4>Detail Anggota</h4>
        </div>

        <div class="card-body">
            <div class="mb-3">
                <strong>Nama:</strong>
                <p>{{ $anggota->nama }}</p>
            </div>

            <div class="mb-3">
                <strong>NIM:</strong>
                <p>{{ $anggota->nim }}</p>
            </div>

            <div class="mb-3">
                <strong>Jabatan:</strong>
                <p>{{ $anggota->jabatan}}</p>
            </div>

            <div class="mb-3">
                <strong>Foto:</strong><br>
                @if ($anggota->foto)
                    <img src="{{ asset('storage/' . $anggota->foto) }}" width="150" class="rounded">
                @else
                    <p>Tidak ada foto</p>
                @endif
            </div>

            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
