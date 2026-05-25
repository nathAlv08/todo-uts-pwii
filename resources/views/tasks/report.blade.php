@extends('layouts.app')
@section('content')
<h1>Laporan Tugas Kedepan</h1>
<a href="{{ route('tasks.index') }}">← Kembali</a>

<table>
    <tr><th>Tanggal</th><th>Jumlah Tugas</th></tr>
    @foreach($reports as $report)
        <tr>
            <td>{{ $report->due_date }}</td>
            <td>{{ $report->total }}</td>
        </tr>
    @endforeach
</table>
@endsection