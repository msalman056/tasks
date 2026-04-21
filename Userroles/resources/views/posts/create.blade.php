@extends('layouts.app')

@section('content')

<h3>Create Post</h3>

<form method="POST" action="{{ route('posts.store') }}">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control">
        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="content" class="form-control"></textarea>
        @error('content') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button class="btn btn-success">Submit</button>
</form>

@endsection