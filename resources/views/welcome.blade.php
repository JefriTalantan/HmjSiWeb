@extends('layouts.app')

@section('title', 'Beranda HIMASI')

@section('content')
    <div class="container py-5">

        {{-- 🖼️ Banner HIMASI --}}
        <div class="text-center mb-5 animate__animated animate__fadeInDown">
            <img src="{{ asset('../5.jpg') }}" alt="Banner HIMASI" class="img-fluid rounded-4 shadow-lg mb-4"
                style="max-height: 600px; object-fit: cover; width: 100%;">
            <h1 class="fw-bold text-primary">Selamat Datang di HIMASI</h1>
            <p class="text-muted fs-5">Himpunan Mahasiswa Sistem Informasi</p>
            <a href="{{ route('anggota.index') }}"
                class="btn btn-primary btn-lg mt-3 shadow-sm animate__animated animate__pulse animate__infinite">
                <i class="bi bi-people-fill"></i> Lihat Anggota
            </a>
        </div>

        {{-- 🕰️ Sejarah HIMASI --}}
        <div class="card border-0 shadow-lg rounded-4 mb-5" data-aos="fade-up">
            <div class="card-body p-5">
                <h2 class="text-center text-primary fw-bold mb-4">
                    <i class="bi bi-clock-history"></i> Sejarah HIMASI
                </h2>
                <p class="fs-5 text-justify">
                    Himpunan Mahasiswa Sistem Informasi (HIMASI) berdiri sebagai wadah aspirasi dan pengembangan diri
                    bagi mahasiswa program studi Sistem Informasi. Didirikan oleh para mahasiswa yang memiliki semangat
                    tinggi untuk berkontribusi dalam dunia teknologi dan organisasi, HIMASI berkomitmen menjadi ruang
                    kolaborasi, inovasi, dan kepemimpinan.
                </p>
                <p class="fs-5 text-justify">
                    Sejak berdiri, HIMASI aktif mengadakan berbagai kegiatan seperti seminar teknologi, workshop
                    pengembangan web, lomba inovasi digital, serta kegiatan sosial masyarakat. HIMASI bertekad untuk
                    menjadi organisasi yang adaptif terhadap perkembangan teknologi dan menjadi inspirasi bagi mahasiswa
                    lainnya.
                </p>
            </div>
        </div>

        {{-- 🎯 Visi & Misi --}}
        <div class="row g-4 mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body p-4">
                        <h3 class="text-primary fw-bold mb-3"><i class="bi bi-eye"></i> Visi</h3>
                        <p class="fs-5">
                            “Menjadikan HIMASI sebagai wadah pengembangan potensi mahasiswa Sistem Informasi yang kreatif,
                            inovatif, berintegritas, dan berdaya saing tinggi di bidang teknologi informasi serta sosial
                            masyarakat.”
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body p-4">
                        <h3 class="text-primary fw-bold mb-3"><i class="bi bi-list-check"></i> Misi</h3>
                        <ul class="fs-5">
                            <li>Meningkatkan kemampuan akademik dan non-akademik mahasiswa Sistem Informasi.</li>
                            <li>Menumbuhkan semangat kepemimpinan dan kerja sama antar anggota HIMASI.</li>
                            <li>Mengembangkan kegiatan yang berorientasi pada teknologi dan masyarakat.</li>
                            <li>Membangun relasi dengan organisasi kemahasiswaan dan instansi eksternal.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- 👥 Struktur Kepengurusan --}}
        <div class="card border-0 shadow-lg rounded-4 mb-5" data-aos="zoom-in">
            <div class="card-body p-5 text-center">
                <h2 class="text-primary fw-bold mb-4">
                    <i class="bi bi-diagram-3"></i> Struktur Kepengurusan HIMASI 2025
                </h2>

                <div class="row justify-content-center g-4">
                    @forelse ($anggotas as $anggota)
                        {{-- Gunakan col-md-3 agar tata letak tetap rapi --}}
                        <div class="col-md-3 col-sm-6" data-aos="flip-left">
                            <div class="card border-0 shadow-sm rounded-4 h-100">

                                {{-- Logika untuk menampilkan foto anggota --}}
                                @if ($anggota->foto)
                                    {{-- PENTING: Menggunakan 'storage/' untuk file yang di-upload,
                                 pastikan symbolic link sudah berfungsi! --}}
                                    <img src="{{ asset('storage/' . $anggota->foto) }}"
                                        alt="{{ $anggota->nama }} - {{ $anggota->jabatan }}"
                                        class="card-img-top rounded-top-4" style="height: 450px; object-fit: cover;"
                                        onerror="this.onerror=null; this.src='{{ asset('images/default.jpg') }}';">
                                @else
                                    {{-- Fallback jika tidak ada foto --}}
                                    <img src="{{ asset('images/default.jpg') }}" alt="Foto Default"
                                        class="card-img-top rounded-top-4" style="height: 220px; object-fit: cover;">
                                @endif

                                <div class="card-body">
                                    <h5 class="fw-bold">{{ $anggota->nama }}</h5>
                                    <p class="text-muted mb-1">{{ $anggota->jabatan }}</p>
                                    <small class="text-secondary">{{ $anggota->nim }}</small>
                                </div>
                            </div>
                        </div>

                    @empty
                        {{-- Tampilkan pesan ini jika tidak ada data anggota di database --}}
                        <div class="col-12">
                            <div class="alert alert-warning border-0" role="alert">
                                <strong>Informasi:</strong> Data kepengurusan HIMASI 2025 belum tersedia.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
@endsection
