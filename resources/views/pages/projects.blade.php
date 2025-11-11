@extends('layouts.app')

@section('title', 'Project')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Project Saya</h1>
    
    <div class="row">
        @foreach($projects as $project)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card project-card h-100">
                <img src="{{ $project['image'] }}" class="card-img-top" alt="{{ $project['title'] }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $project['title'] }}</h5>
                    <p class="card-text">{{ $project['description'] }}</p>
                    <div class="mb-3">
                        @foreach(array_slice($project['technologies'], 0, 3) as $tech)
                            <span class="badge bg-primary me-1 mb-1">{{ $tech }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('project.detail', $project['id']) }}" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    .project-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .project-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
</style>
@endsection