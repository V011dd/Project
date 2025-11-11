@extends('layouts.app')

@section('title', 'Project')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Project Saya</h1>
    
    @if(isset($projects) && count($projects) > 0)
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
                        @if(count($project['technologies']) > 3)
                            <span class="badge bg-secondary">+{{ count($project['technologies']) - 3 }} more</span>
                        @endif
                    </div>
                    <a href="{{ route('project.detail', $project['id']) }}" class="btn btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-5">
        <h3>Belum ada project</h3>
        <p>Project akan segera ditambahkan.</p>
    </div>
    @endif
</div>

<style>
.project-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.project-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.card-img-top {
    height: 200px;
    object-fit: cover;
}
</style>
@endsection