<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index()
    {
        // Menampilkan daftar tugas yang belum selesai
        $tasks = Task::where('is_completed', false)->orderBy('due_date', 'asc')->get();
        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        // Menyimpan tugas baru beserta deskripsinya
        Task::create($request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
        ]));
        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function update(Request $request, Task $task)
    {
        // Memperbarui tugas yang belum selesai beserta deskripsinya
        if (!$task->is_completed) {
            $task->update($request->validate([
                'title' => 'required|string|max:255', 
                'description' => 'nullable|string', 
                'due_date' => 'required|date'
            ]));
        }
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy(Task $task)
    {
        // Memastikan hanya tugas yang belum selesai yang bisa dihapus
        if (!$task->is_completed) {
            $task->delete();
        }
        return redirect()->back();
    }

    public function complete(Task $task)
    {
        // Menandai tugas sebagai selesai beserta tanggalnya
        $task->update(['is_completed' => true, 'completed_at' => Carbon::now()]);
        return redirect()->back();
    }

    public function edit(Task $task)
    {
        // Menampilkan form edit tugas
        return view('tasks.edit', compact('task'));
    }

    public function history(Request $request)
    {
        // Menampilkan tugas selesai berdasarkan rentang waktu pencarian
        $query = Task::where('is_completed', true);
        if ($request->has(['start_date', 'end_date'])) {
            $query->whereBetween('completed_at', [$request->start_date, $request->end_date]);
        }
        $tasks = $query->get();
        return view('tasks.history', compact('tasks'));
    }

    public function report()
    {
        // Menghitung jumlah tugas yang harus diselesaikan per tanggal ke depan
        $reports = Task::selectRaw('due_date, count(*) as total')
            ->where('is_completed', false)
            ->whereDate('due_date', '>=', Carbon::today())
            ->groupBy('due_date')
            ->orderBy('due_date', 'asc')
            ->get();
        return view('tasks.report', compact('reports'));
    }
}
