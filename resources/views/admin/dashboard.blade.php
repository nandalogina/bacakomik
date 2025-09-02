@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Dashboard</h1>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Comics
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_comics']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Chapters
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_chapters']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-journals fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Users
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_users']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Comments
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_comments']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-chat fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.comics.create') }}" class="btn btn-primary btn-block">
                                <i class="bi bi-plus-circle"></i> Add New Comic
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.genres.index') }}" class="btn btn-success btn-block">
                                <i class="bi bi-tags"></i> Manage Genres
                            </a>
                        </div>
                        @can('manage users')
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-info btn-block">
                                <i class="bi bi-people"></i> Manage Users
                            </a>
                        </div>
                        @endcan
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.comics.index') }}" class="btn btn-warning btn-block">
                                <i class="bi bi-list"></i> View All Comics
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Activity -->
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Latest Comics</h6>
                </div>
                <div class="card-body">
                    @foreach($latestComics as $comic)
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('storage/' . $comic->cover_image) }}" 
                                 alt="{{ $comic->title }}" 
                                 class="rounded me-3" style="width: 50px; height: 70px; object-fit: cover;">
                            <div>
                                <h6 class="mb-1">{{ $comic->title }}</h6>
                                <small class="text-muted">{{ $comic->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Comics by Views</h6>
                </div>
                <div class="card-body">
                    @foreach($topComics as $comic)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('storage/' . $comic->cover_image) }}" 
                                     alt="{{ $comic->title }}" 
                                     class="rounded me-3" style="width: 40px; height: 56px; object-fit: cover;">
                                <div>
                                    <h6 class="mb-0">{{ Str::limit($comic->title, 20) }}</h6>
                                </div>
                            </div>
                            <span class="badge bg-primary">{{ number_format($comic->views) }} views</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection