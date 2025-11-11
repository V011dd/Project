@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Halo, Saya Alhabibi</h1>
                <p class="lead">Mahasiswa</p>
                <p class="mb-4"><strong>Saya adalah mahasiswa Teknologi Informasi yang memiliki minat besar di bidang pengembangan perangkat lunak, desain antarmuka, dan keamanan sistem. Terampil dalam menggunakan berbagai bahasa pemrograman seperti C#, HTML, CSS, dan JavaScript. Saya senang mempelajari teknologi baru dan terus mengasah kemampuan untuk menciptakan solusi digital yang bermanfaat dan efisien.</strong></p>
                <a href="{{ route('projects') }}" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-eye me-2"></i>Lihat Project
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>Hubungi Saya
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="images/IMG-20251021-WA0021.jpg" 
                     alt="Profile" class="rounded-circle img-fluid shadow" 
                     style="max-width: 300px; border: 5px solid white;">
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Skills & Teknologi</h2>
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-code fa-2x text-primary mb-3"></i>
                        <h5>HTML</h5>
                        <div class="mt-3">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-server fa-2x text-success mb-3"></i>
                        <h5>CSS</h5>
                        <div class="mt-3">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-database fa-2x text-info mb-3"></i>
                        <h5>JavaScript</h5>
                        <div class="mt-3">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-tools fa-2x text-warning mb-3"></i>
                        <h5>C#</h5>
                        <div class="mt-3">
                        </div>
                    </div>
                </div>
            </div>
                        <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-server fa-2x text-success mb-3"></i>
                        <h5>Microsoft Office</h5>
                        <div class="mt-3">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection