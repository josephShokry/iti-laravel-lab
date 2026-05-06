@extends('layouts.app')

@section('content')
    <header>
        <h1>Edit Post</h1>
        <a href="{{ route('posts.index') }}" class="btn btn-primary">Back to List</a>
    </header>

    <div class="card" style="padding: 2rem;">
        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="5">{{ old('description', $post->description) }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="user_id">Post Creator</label>
                <select name="user_id" id="user_id">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $post->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Post Image (Optional)</label>
                @if($post->image)
                    <div style="margin-bottom: 0.5rem;">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="" style="width: 100px; height: 100px; object-fit: cover; border-radius: 0.5rem;">
                    </div>
                @endif
                <input type="file" name="image" id="image">
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update Post</button>
        </form>
    </div>
@endsection
