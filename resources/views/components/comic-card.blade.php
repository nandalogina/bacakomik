<div class="card comic-card h-100">
    <img src="{{ asset('storage/' . $comic->cover_image) }}" 
         class="card-img-top comic-cover" 
         alt="{{ $comic->title }}">
    <div class="card-body p-2">
        <h6 class="card-title mb-1" style="font-size: 0.9rem;">
            <a href="{{ route('comics.show', $comic->slug) }}" 
               class="text-decoration-none text-dark">
                {{ Str::limit($comic->title, 25) }}
            </a>
        </h6>
        <div class="mb-2">
            @foreach($comic->genres->take(2) as $genre)
                <span class="badge genre-badge me-1" 
                      style="background-color: {{ $genre->color }}; font-size: 0.65rem;">
                    {{ $genre->name }}
                </span>
            @endforeach
        </div>
        <small class="text-muted d-flex justify-content-between">
            <span><i class="bi bi-eye"></i> {{ number_format($comic->views) }}</span>
            <span class="badge bg-{{ $comic->status === 'ongoing' ? 'success' : ($comic->status === 'completed' ? 'primary' : 'warning') }}">
                {{ ucfirst($comic->status) }}
            </span>
        </small>
    </div>
</div>