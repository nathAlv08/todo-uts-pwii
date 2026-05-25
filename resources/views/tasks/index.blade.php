@extends('layouts.app')
@section('content')
<h1>Daftar Tugas Belum Selesai</h1>
<div class="nav-links">
    <a href="{{ route('tasks.history') }}" class="link-nav">Riwayat Selesai</a> | 
    <a href="{{ route('tasks.report') }}" class="link-nav">Laporan Kedepan</a>
</div>

<div class="card">
    <form action="{{ route('tasks.store') }}" method="POST" style="box-shadow: none; padding: 0; margin: 0;">
        @csrf
        <input type="text" name="title" placeholder="Judul Tugas" required>
        <textarea name="description" placeholder="Deskripsi Tugas (Opsional)"></textarea>
        <input type="date" name="due_date" required>
        <button type="submit">Tambah Tugas Baru</button>
    </form>
</div>

<ul>
    @forelse($tasks as $task)
        <li>
            <div class="task-info">
                <h3>{{ $task->title }}</h3>
                @if($task->description)
                    <p>{{ $task->description }}</p>
                @endif
                <span class="task-meta">Tenggat: {{ \Carbon\Carbon::parse($task->due_date)->format('d F Y') }}</span>
            </div>
            <div class="action-group">
                <form action="{{ route('tasks.complete', $task) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-action">Selesai</button>
                </form>
                
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-action btn-edit">Edit</a>

                <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-action btn-hapus">Hapus</button>
                </form>
            </div>
        </li>
    @empty
        <div class="empty-state">🎉 Belum ada tugas yang perlu dikerjakan. Saatnya bersantai!</div>
    @endforelse
</ul>
@endsection