@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white text-center py-4">
            <h3 class="mb-0">Tentang Himpunan Mahasiswa Sistem Informasi (HIMASI)</h3>
        </div>

        <div class="card-body p-4">
            {{-- Bagian 1: Profil HIMASI --}}
            <div class="text-center mb-5">
                <img src="{{ asset('../logohimasi.png') }}"
                     alt="Logo HIMASI"
                     class="img-fluid mb-3"
                     style="max-width: 180px;">
                <p class="text-muted fs-5" style="text-align: justify;">
                    Himpunan Mahasiswa Sistem Informasi (HIMASI) adalah organisasi mahasiswa yang menjadi wadah bagi
                    seluruh mahasiswa Sistem Informasi untuk belajar, berinovasi, dan berkolaborasi.
                    HIMASI hadir untuk mengembangkan potensi anggotanya dalam bidang akademik, teknologi, organisasi,
                    serta kegiatan sosial kemahasiswaan.
                </p>
            </div>

            <hr>

            {{-- Bagian 2: Kegiatan HIMASI --}}
            <div class="mb-5">
                <h4 class="text-primary mb-3 text-center">Kegiatan Utama HIMASI</h4>
                <div class="row text-center">
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <i class="bi bi-laptop fs-1 text-primary"></i>
                                <h5 class="mt-3">Workshop & Pelatihan</h5>
                                <p class="text-muted">
                                    HIMASI menyelenggarakan berbagai pelatihan seperti desain UI/UX,
                                    pengembangan web, hingga analisis data untuk meningkatkan kemampuan mahasiswa.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <i class="bi bi-people fs-1 text-success"></i>
                                <h5 class="mt-3">Kegiatan Sosial</h5>
                                <p class="text-muted">
                                    HIMASI aktif dalam kegiatan sosial seperti HIMASI Peduli, donasi, dan
                                    pengabdian masyarakat sebagai bentuk kontribusi mahasiswa Sistem Informasi terhadap lingkungan sekitar.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <i class="bi bi-trophy fs-1 text-warning"></i>
                                <h5 class="mt-3">Kompetisi & Acara Kampus</h5>
                                <p class="text-muted">
                                    HIMASI juga menjadi pelopor berbagai lomba, seminar teknologi, dan acara kreatif
                                    untuk memperkuat hubungan antar mahasiswa dan mendorong semangat berprestasi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            {{-- Bagian 3: Manfaat Bergabung --}}
            <div class="text-center mb-5">
                <h4 class="text-primary mb-3">Kenapa Harus Bergabung dengan HIMASI?</h4>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <ul class="list-group list-group-flush text-start">
                            <li class="list-group-item">
                                🤝 <strong>Relasi & Networking:</strong> Perluas jaringan dengan mahasiswa, dosen, dan alumni berprestasi.
                            </li>
                            <li class="list-group-item">
                                💡 <strong>Pengembangan Diri:</strong> Asah kemampuan komunikasi, kepemimpinan, dan manajemen waktu.
                            </li>
                            <li class="list-group-item">
                                💻 <strong>Skill Teknis:</strong> Ikuti pelatihan teknologi untuk mendukung karier di dunia IT dan bisnis digital.
                            </li>
                            <li class="list-group-item">
                                🚀 <strong>Kesempatan Berkontribusi:</strong> Ambil bagian dalam kegiatan dan proyek yang berdampak positif.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Bagian 4: Program Unggulan --}}
            <div class="mb-5">
                <h4 class="text-primary mb-3 text-center">Program Unggulan HIMASI</h4>
                <div class="row text-center">
                    <div class="col-md-6 mb-4">
                        <div class="p-4 border rounded shadow-sm bg-light">
                            <h5 class="text-dark">HIMASI Tech Talk</h5>
                            <p class="text-muted">
                                Diskusi santai bersama praktisi dan alumni Sistem Informasi mengenai dunia kerja, teknologi, dan inovasi digital.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="p-4 border rounded shadow-sm bg-light">
                            <h5 class="text-dark">HIMASI Creative Project</h5>
                            <p class="text-muted">
                                Program tahunan di mana anggota HIMASI berkolaborasi membuat produk digital seperti website, aplikasi, atau kampanye sosial.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol kembali --}}
            <div class="text-center">
                <a href="{{ url('/') }}" class="btn btn-outline-primary">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
