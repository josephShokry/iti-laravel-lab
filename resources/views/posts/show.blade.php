@extends('layouts.app')
@section('title', 'Post Details')
@section('content')
    <h1 class="text-2xl font-bold">{{ $post['title'] }}</h1>
    <p class="text-gray-600">{{ $post['body'] }}</p>
    <p class="text-gray-600">{{ $post['author'] }}</p>
    <a href="{{ route('posts.index') }}" class="text-blue-600">Back to Posts</a>
@endsection