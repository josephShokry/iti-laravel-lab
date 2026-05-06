@extends('layouts.app')

@section('content')
    <header>
        <h1>Post Details</h1>
        <a href="{{ route('posts.index') }}" class="btn btn-primary">Back to List</a>
    </header>

    <div class="card" style="padding: 2rem;">
        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" alt="" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 0.75rem; margin-bottom: 1.5rem;">
        @endif
        <h2 style="margin-bottom: 1rem;">{{ $post->title }}</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.5rem;">
            By <strong>{{ $post->user->name }}</strong> on {{ $post->created_at->toFormattedDateString() }}
        </p>
        
        <div style="background: #f1f5f9; padding: 1.5rem; border-radius: 0.5rem;">
            <h3 style="font-size: 1rem; margin-bottom: 0.5rem;">Description:</h3>
            <p>{{ $post->description }}</p>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Edit Post</a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Post</button>
            </form>
        </div>
    </div>
@endsection