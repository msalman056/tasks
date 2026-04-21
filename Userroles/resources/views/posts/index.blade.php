@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Posts</h3>

    @if(auth()->user()->role == 'author')
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Create Post</a>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>Title</th>
        <th>Content</th>
        <th>User</th>
        <th>Action</th>
    </tr>

    @foreach($posts as $post)
    <tr>
        <td>{{ $post->title }}</td>
        <td>{{ $post->content }}</td>
        <td>{{ $post->user->name }}</td>
        <td class="d-flex gap-1">
            {{-- Action Buttons: Admin Only --}}
            @if(auth()->user()->role == 'admin')
                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="{{ route('posts.destroy', $post->id) }}" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            @endif
        </td>
    </tr>
    @endforeach
</table>

@endsection