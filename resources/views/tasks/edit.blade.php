@extends('layouts.app')
@section('content')
<h1>Edit Tugas</h1>
<div class="nav-links">
    <a href="{{ route('tasks.index') }}" class="link-nav">← Batal dan Kembali</a>
</div>

<div class="card">
    <form action="{{ route('tasks.update', $task) }}" method="POST" style="box-shadow: none; padding: 0; margin: 0;">
        @csrf @method('PUT')
        <input type="text" name="title" value="{{ $task->title }}" required>
        <textarea name="description" placeholder="Deskripsi Tugas (Opsional)">{{ $task->description }}</textarea>
        <input type="date" name="due_date" value="{{ $task->due_date }}" required>
        <button type="submit">Simpan Perubahan</button>
    </form>
</div>
@endsection