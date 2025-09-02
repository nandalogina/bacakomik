@extends('layouts.app')

@section('title', 'Edit Comment')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Komentar</h5>
                    <small class="text-muted">
                        {{ $comment->chapter->comic->title }} - Chapter {{ $comment->chapter->chapter_number }}
                    </small>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('user.comments.update', $comment) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="comment" class="form-label">Komentar</label>
                            <textarea name="comment" id="comment" class="form-control @error('comment') is-invalid @enderror" 
                                      rows="5" required>{{ old('comment', $comment->comment) }}</textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('user.comments.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Komentar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection