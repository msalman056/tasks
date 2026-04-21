<!DOCTYPE html>
<html>
<head>
    <title>Post System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">Post System</span>

    <div class="d-flex align-items-center">
        @auth
            <a href="{{ route('posts.index') }}" class="btn btn-link text-white text-decoration-none me-3">All Posts</a>
            @if(auth()->user()->role === 'author' || auth()->user()->role === 'admin')
                <a href="{{ route('posts.create') }}" class="btn btn-link text-white text-decoration-none me-3">Create Post</a>
            @endif
            <span class="text-white me-3">
                {{ auth()->user()->name }} ({{ auth()->user()->role }})
            </span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">Register</a>
        @endauth
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>