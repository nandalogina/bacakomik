@extends('layouts.app')

@section('title', 'My Comments')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-chat-dots"></i> Komentar Saya</h2>
                <a href="{{ route('home') }}" class="btn btn-outline-primary">
                    <i class="bi bi-house"></i> Home
                </a>
            </div>

            @forelse($comments as $comment)
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">
                                <a href="{{ route('comics.show', $comment->chapter->comic->slug) }}" 
                                   class="text-decoration-none">
                                    {{ $comment->chapter->comic->title }}
                                </a>
                            </h6>
                            <small class="text-muted">
                                Chapter {{ $comment->chapter->chapter_number }}: {{ $comment->chapter->title }}
                            </small>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('user.comments.edit', $comment) }}" 
                               class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-outline-danger" 
                                    onclick="deleteComment({{ $comment->id }})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">{{ $comment->comment }}</p>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> {{ $comment->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-chat-dots display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Belum ada komentar</h4>
                    <p class="text-muted">Mulai baca komik dan berikan komentar Anda!</p>
                    <a href="{{ route('comics.index') }}" class="btn btn-primary">
                        <i class="bi bi-book"></i> Lihat Komik
                    </a>
                </div>
            @endforelse

            {{ $comments->links() }}
        </div>
    </div>
</div>

<!-- Delete Comment Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Komentar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus komentar ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function deleteComment(commentId) {
        const form = document.getElementById('deleteForm');
        form.action = `/comments/${commentId}`;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush
