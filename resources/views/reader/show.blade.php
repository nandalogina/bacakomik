<!-- Reader Page -->
<div class="reader">
    <div class="reader-header">
        <a href="{{ route('comics.show', $chapter->comic->id) }}">← Back to Comic</a>
        <h2>{{ $chapter->comic->title }} - Chapter {{ $chapter->number }}</h2>
    </div>

    <!-- Chapter Navigation -->
    <div class="chapter-navigation">
        @if($previousChapter)
            <a href="{{ route('reader.show', $previousChapter->id) }}" class="nav-btn">← Previous</a>
        @endif
        @if($nextChapter)
            <a href="{{ route('reader.show', $nextChapter->id) }}" class="nav-btn">Next →</a>
        @endif
    </div>

    <!-- Comic Pages -->
    <div class="comic-pages">
        @foreach($chapter->pages as $page)
            <img src="{{ asset('storage/' . $page->image_path) }}" alt="Page {{ $loop->iteration }}">
        @endforeach
    </div>

    <!-- Chapter Navigation (Bottom) -->
    <div class="chapter-navigation">
        @if($previousChapter)
            <a href="{{ route('reader.show', $previousChapter->id) }}" class="nav-btn">← Previous</a>
        @endif
        @if($nextChapter)
            <a href="{{ route('reader.show', $nextChapter->id) }}" class="nav-btn">Next →</a>
        @endif
    </div>

    <!-- Comment Section -->
    <div class="comments-section">
        <h3>Comments</h3>

        <!-- Add Comment -->
        @auth
            <form action="{{ route('comments.store') }}" method="POST" class="comment-form">
                @csrf
                <textarea name="content" placeholder="Write your comment..." required></textarea>
                <input type="hidden" name="chapter_id" value="{{ $chapter->id }}">
                <button type="submit">Post Comment</button>
            </form>
        @else
            <p><a href="{{ route('login') }}">Login</a> to post a comment.</p>
        @endauth

        <!-- Display Comments -->
        @forelse($chapter->comments as $comment)
            <div class="comment">
                <strong>{{ $comment->user->name }}</strong> 
                <p>{{ $comment->content }}</p>
                <small>{{ $comment->created_at->diffForHumans() }}</small>

                @if(auth()->id() === $comment->user_id)
                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                @endif
            </div>
        @empty
            <p>No comments yet. Be the first to comment!</p>
        @endforelse
    </div>
</div>

<!-- Reader Styles -->
<style>
    .reader { max-width: 800px; margin: auto; }
    .comic-pages img { width: 100%; margin-bottom: 20px; }
    .chapter-navigation { display: flex; justify-content: space-between; margin: 20px 0; }
    .nav-btn { background: #333; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    .comments-section { margin-top: 40px; }
    .comment-form textarea { width: 100%; padding: 10px; margin-bottom: 10px; }
    .comment { border-bottom: 1px solid #ccc; padding: 10px 0; }
    .delete-btn { background: red; color: white; border: none; padding: 5px 10px; cursor: pointer; }
</style>

<!-- Reader Script (Keyboard Navigation) -->
<script>
    document.addEventListener("keydown", function(event) {
        if (event.key === "ArrowLeft" && "{{ $previousChapter ? 'true' : '' }}" === "true") {
            window.location.href = "{{ $previousChapter ? route('reader.show', $previousChapter->id) : '#' }}";
        }
        if (event.key === "ArrowRight" && "{{ $nextChapter ? 'true' : '' }}" === "true") {
            window.location.href = "{{ $nextChapter ? route('reader.show', $nextChapter->id) : '#' }}";
        }
    });
</script>
