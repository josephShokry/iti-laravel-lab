<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Posts App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">
    <nav class="bg-white border-b border-gray-200 px-6 py-4">
        <a href="{{ route('posts.index') }}" class="font-bold text-blue-600">Posts App</a>
    </nav>
    <main class="container mx-auto px-6 py-8">
        @yield('content')
    </main>
</body>

</html>