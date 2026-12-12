@extends('layout.user')

@section('title', 'Beranda - Tasklist')

@section('content')
<!-- Hero Section -->
<section class="bg-dark text-white py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-primary mb-2">Web Pengelola Tugas</span>
                <h1 class="display-5 fw-bold mb-3">
                    Kelola & Pantau Tugas Secara Efisien
                </h1>
                <p class="lead text-white-50 mb-4">
                    Lihat daftar tugas berdasarkan kategori, cek deskripsi pekerjaan, dan pantau tenggat waktu pengerjaan dalam satu tempat.
                </p>

                <!-- Form Pencarian Cepat -->
                <form action="{{ route('user.katalog-tugas') }}" method="GET" class="d-flex gap-2 mb-3" style="max-width: 500px;">
                    <input type="text" name="cari" class="form-control form-control-lg" placeholder="Cari nama tugas...">
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                <a href="{{ route('user.katalog-tugas') }}" class="btn btn-outline-light">
                    Lihat Semua Katalog Tugas <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Fitur Utama -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="text-primary fs-1 mb-2"><i class="bi bi-folder2-open"></i></div>
                    <h5 class="fw-bold">Kategori Terstruktur</h5>
                    <p class="text-muted mb-0">Tugas dikelompokkan berdasarkan kategori agar mudah dicari dan dipilah.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="text-danger fs-1 mb-2"><i class="bi bi-calendar-event"></i></div>
                    <h5 class="fw-bold">Pantauan Deadline</h5>
                    <p class="text-muted mb-0">Setiap tugas dilengkapi tanggal batas waktu pengerjaan yang jelas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-4">
                    <div class="text-success fs-1 mb-2"><i class="bi bi-check2-circle"></i></div>
                    <h5 class="fw-bold">Terhubung Panel Admin</h5>
                    <p class="text-muted mb-0">Data tugas yang dikelola admin langsung tampil otomatis di katalog user.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection