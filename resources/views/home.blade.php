@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="bg-primary text-white rounded p-5 text-center">
                <h1 class="display-4">Selamat Datang di Comic Reader</h1>
                <p class="lead">Baca ribuan komik favorit Anda secara gratis!</p>
                <a href="{{ route('comics.index') }}" class="btn btn-light btn-lg">
                    <i class="bi bi-book"></i> Mulai Membaca
                </a>
            </div>
        </div>
    </div>

    <!-- Popular Comics -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2><i class="bi bi-fire"></i> Komik Popular</h2>
                <a href="{{ route('comics.index') }}" class="btn btn-outline-primary">Lihat Semua</a>
            </div>
            
            <div class="row">
                @foreach($popularComics as $comic)
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                        @include('components.comic-card', ['comic' => $comic])
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Latest Comics -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2><i class="bi bi-clock"></i> Komik Terbaru</h2>
                <a href="{{ route('comics.index') }}" class="btn btn-outline-primary">Lihat Semua</a>
            </div>
            
            <div class="row">
                @foreach($latestComics as $comic)
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                        @include('components.comic-card', ['comic' => $comic])
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Latest Chapters -->
    <div class="row">
        <div class="col-lg-8 mb-4">
            <h2><i class="bi bi-journal-plus"></i> Chapter Terbaru</h2>
            <div class="card">
                <div class="card-body">
                    @foreach($latestChapters as $chapter)
                        <div class="d-flex align-items-center border-bottom pb-2 mb-2">
                            <img src="{{ asset('storage/' . $chapter->comic->cover_image) }}" 
                                 alt="{{ $chapter->comic->title }}" 
                                 class="rounded me-3" style="width: 50px; height: 70px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    <a href="{{ route('comics.show', $chapter->comic->slug) }}" 
                                       class="text-decoration-none">
                                        {{ $chapter->comic->title }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    <a href="{{ route('reader.show', [$chapter->comic->slug, $chapter->slug]) }}" 
                                       class="text-decoration-none">
                                        Chapter {{ $chapter->chapter_number }}: {{ $chapter->title }}
                                    </a>
                                </small>
                            </div>
                            <small class="text-muted">{{ $chapter->created_at->diffForHumans() }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <h2><i class="bi bi-tags"></i> Genre</h2>
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($genres as $genre)
                            <a href="{{ route('search', ['genre' => $genre->slug]) }}" 
                               class="badge text-decoration-none genre-badge" 
                               style="background-color: {{ $genre->color }};">
                                {{ $genre->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection