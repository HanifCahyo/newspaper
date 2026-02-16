@extends('layouts.app')
@section('content')
    <div class="container">
        <h1>Edit Berita</h1>
        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="title" value="{{ $post->title }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Isi Berita</label>
                <textarea name="content" class="form-control" rows="5" required>{{ $post->content }}</textarea>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
