@extends('layouts.app')
@section('content')
    <div class="container">
        <h1>Tambah Berita</h1>
        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Isi Berita</label>
                <textarea name="content" class="form-control" rows="5" required></textarea>
            </div>
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
