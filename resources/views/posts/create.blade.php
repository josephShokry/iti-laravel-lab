@extends('layouts.app')
@section('title', 'Create Post')
@section('content')
    <h1 class="text-2xl font-bold">Create Post</h1>
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="title" class="block text-gray-700">Title</label>
            <input type="text" name="title" id="title" class="w-full border border-gray-300 rounded px-4 py-2">
        </div>
        <div class="mb-4">
            <label for="body" class="block text-gray-700">Body</label>
            <textarea name="body" id="body" class="w-full border border-gray-300 rounded px-4 py-2"></textarea>
        </div>
        <div class="mb-4">
            <label for="author" class="block text-gray-700">Author</label>
            <input type="text" name="author" id="author" class="w-full border border-gray-300 rounded px-4 py-2">
        </div>
        <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm 
                  font-medium text-white hover:bg-blue-500">
            Create
        </button>
    </form>
@endsection
