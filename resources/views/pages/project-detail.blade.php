@extends('layouts.app')

@section('title', $project['title'] . ' - Detail Project')

@section('content')
<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="container py-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('projects') }}">Project</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $project['title'] }}</li>
    </ol>
</nav>

<!-- Project Detail Section -->
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" class="img-fluid rounded mb-4">
            <h1 class="display-5 fw-bold mb-3">{{ $project['title'] }}</h1>
            <p class="lead mb-4">{{ $project['full_description'] }}</p>
            
            <h3 class="mb-3">Teknologi yang Digunakan</h3>
            <div class="mb-4">
                @foreach($project['technologies'] as $technology)
                    <span class="badge bg-primary me-1 mb-2 py-2 px-3">{{ $technology }}</span>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Project</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Kategori:</strong></td>
                            <td>{{ $project['category'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Klien:</strong></td>
                            <td>{{ $project['client'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Durasi:</strong></td>
                            <td>{{ $project['duration'] }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body text-center">
                    <a href="{{ $project['demo_url'] }}" class="btn btn-primary btn-lg w-100 mb-3" target="_blank">
                        Live Demo
                    </a>
                    <a href="{{ $project['github_url'] }}" class="btn btn-outline-dark btn-lg w-100" target="_blank">
                        Source Code
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12 text-center">
            <a href="{{ route('projects') }}" class="btn btn-outline-secondary">
                Kembali ke Semua Project
            </a>
        </div>
    </div>
</div>
@endsection