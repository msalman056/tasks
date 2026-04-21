@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h3>{{ $post->title }}</h3>
        <div>
            @if(auth()->user()->role == 'admin')
                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>
            @endif
        </div>
    </div>
    <div class="card-body">
        <p>{{ $post->content }}</p>
    </div>
    <div class="card-footer text-muted">
        Posted by: {{ $post->user->name }} on {{ $post->created_at->format('M d, Y') }}
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to Posts</a>
</div>

@endsection
