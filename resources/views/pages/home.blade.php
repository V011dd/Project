@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Halo, Saya John Doe</h1>
                <p class="lead">Fullstack Developer & UI/UX Designer</p>
                <p>Saya berspesialisasi dalam pengembangan web modern dengan teknologi terbaru.</p>
                <a href="{{ route('projects') }}" class="btn btn-light btn-lg mt-3">Lihat Project Saya</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://via.placeholder.com/400x400" alt="Profile" class="rounded-circle img-fluid" style="max-width: 300px;">
            </div>
        </div>
    </div>
</section>
@endsection