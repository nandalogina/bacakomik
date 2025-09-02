<!-- Comic Info Card -->
<div class="card comic">
    <img src="{{ asset('storage/' . $comic->cover_image) }}" alt="{{ $comic->title }} Cover" class="card-img">
    <div class="card-content">
        <h3>{{ $comic->title }}</h3>
        <p><strong>Author:</strong> {{ $comic->author }}</p>
        <p>{{ $comic->description }}</p>
    </div>
</div>

<!-- Chapter List -->
<div class="card chapter-list">
    <div class="card-content">
        <h3>Chapters</h3>
        <ul>
            @forelse($comic->chapters as $chapter)
                <li>
                    <a href="{{ route('reader.show', $chapter->id) }}">
                        Chapter {{ $chapter->number }} - {{ $chapter->title }}
                    </a>
                </li>
            @empty
                <li>No chapters available yet.</li>
            @endforelse
        </ul>
    </div>
</div>
