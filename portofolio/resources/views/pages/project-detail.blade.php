@extends('layouts.app')

@section('title', $project['title'] . ' - Detail Project')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">{{ $project['title'] }}</li>
        </ol>
    </nav>

    <!-- Project Header -->
    <div class="row mb-5">
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold">{{ $project['title'] }}</h1>
            <p class="lead">{{ $project['full_description'] }}</p>
            
            <div class="project-meta mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Klien:</strong> {{ $project['client'] }}<br>
                        <strong>Kategori:</strong> {{ $project['category'] }}<br>
                        <strong>Status:</strong> 
                        <span class="badge bg-success">{{ $project['status'] }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Durasi:</strong> {{ $project['duration'] }}<br>
                        <strong>Tanggal Launch:</strong> {{ $project['launch_date'] }}
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mb-4">
                @if($project['demo_url'] != '#')
                <a href="{{ $project['demo_url'] }}" class="btn btn-primary me-2" target="_blank">
                    <i class="fas fa-external-link-alt me-1"></i> Live Demo
                </a>
                @endif
                @if($project['github_url'] != '#')
                <a href="{{ $project['github_url'] }}" class="btn btn-outline-dark me-2" target="_blank">
                    <i class="fab fa-github me-1"></i> Source Code
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Project Images -->
    @if(isset($project['images']) && count($project['images']) > 0)
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="mb-4">Gambar Project</h3>
            <div id="projectCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($project['images'] as $index => $image)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ $image }}" class="d-block w-100 rounded" alt="Project Image {{ $index + 1 }}">
                    </div>
                    @endforeach
                </div>
                @if(count($project['images']) > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#projectCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#projectCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Project Details -->
    <div class="row">
        <div class="col-lg-8">
            <h3 class="mb-4">Detail Project</h3>
            <div class="project-content">
                {!! $project['detailed_description'] !!}
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Technologies Used -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Teknologi yang Digunakan</h5>
                </div>
                <div class="card-body">
                    @foreach($project['technologies'] as $tech)
                    <span class="badge bg-secondary me-1 mb-2">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Project Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Project</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Klien/Tugas:</strong></td>
                            <td>{{ $project['client'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kategori:</strong></td>
                            <td>{{ $project['category'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Durasi:</strong></td>
                            <td>{{ $project['duration'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td><span class="badge bg-success">{{ $project['status'] }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Launch Date:</strong></td>
                            <td>{{ $project['launch_date'] }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="row mt-5">
        <div class="col-12 text-center">
            <a href="{{ route('projects') }}" class="btn btn-outline-primary me-3">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Project
            </a>
            <a href="{{ route('contact') }}" class="btn btn-primary">
                <i class="fas fa-envelope me-1"></i> Hubungi Saya
            </a>
        </div>
    </div>
</div>

<!-- Tambahkan Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
.project-meta {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #007bff;
}

.carousel-item img {
    height: 500px;
    object-fit: cover;
}

.project-content ul {
    padding-left: 20px;
}

.project-content li {
    margin-bottom: 8px;
}

.breadcrumb {
    background-color: transparent;
    padding: 0;
}
</style>
@endsection