@extends('layouts.app')
@section('title', 'All Posts')
@section('content')

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">All Posts</h1>
        <a href="{{ route('posts.create') }}" class="rounded-lg bg-blue-600 px-5 py-2 text-sm 
                  font-medium text-white hover:bg-blue-500">
            New Post
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left font-medium">Title</th>
                    <th class="px-4 py-2 text-left font-medium">Author</th>
                    <th class="px-4 py-2 text-left font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($posts as $post)
                    <tr>
                        <td class="px-4 py-3">{{ $post['title'] }}</td>
                        <td class="px-4 py-3">{{ $post['author'] }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('posts.show', $post['id']) }}" class="text-blue-600 text-xs">View</a>
                            <a href="{{ route('posts.edit', $post['id']) }}" class="text-yellow-600 text-xs">Edit</a>
                            <form method="POST" action="{{ route('posts.destroy', $post['id']) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-600 text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection