@extends('layouts.app')
@section('content')
<h1>Riwayat Tugas Selesai</h1>
<a href="{{ route('tasks.index') }}">← Kembali</a>
<br><br>

<form action="{{ route('tasks.history') }}" method="GET">
    Mulai: <input type="date" name="start_date" required>
    Sampai: <input type="date" name="end_date" required>
    <button type="submit">Cari</button>
</form>

<ul>
    @foreach($tasks as $task)
        <li>{{ $task->title }} - Diselesaikan pada: {{ \Carbon\Carbon::parse($task->completed_at)->format('Y-m-d') }}</li>
    @endforeach
</ul>
@endsection