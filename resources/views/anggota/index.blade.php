@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Anggota HIMSI</h2>
        <a href="{{ route('anggota.create') }}" class="btn btn-primary">Tambah Anggota</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>no</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($anggotas as $anggota)
                <tr>
                    <td>{{ $loop->iteration + ($anggotas->currentPage() - 1) * $anggotas->perPage() }}</td>
                    <td>
                        @if ($anggota->foto)
                            <img src="{{ asset('storage/' . $anggota->foto) }}" alt="foto" width="60">
                        @else
                            <span class="text-muted">No photo</span>
                        @endif
                    </td>
                    <td>{{ $anggota->nama }}</td>
                    <td>{{ $anggota->nim }}</td>
                    <td>{{ $anggota->jabatan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('anggota.show', $anggota->id) }}" class="btn btn-sm btn-info">Lihat</a>
                        <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('anggota.destroy', $anggota) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Hapus data?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada anggota.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $anggotas->links() }}
@endsection
