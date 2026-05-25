<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_tasks_index()
    {
        // Memastikan halaman utama bisa diakses dengan sukses
        $this->get('/')->assertStatus(200);
    }

    public function test_user_can_create_task()
    {
        // Mengetes apakah tugas baru berhasil disimpan ke database
        $this->post('/tasks', ['title' => 'Tugas Baru', 'due_date' => '2026-06-01']);
        $this->assertDatabaseHas('tasks', ['title' => 'Tugas Baru']);
    }

    public function test_user_can_edit_uncompleted_task()
    {
        // Mengetes fitur edit pada tugas yang statusnya belum selesai
        $task = Task::create(['title' => 'Tugas Lama', 'due_date' => '2026-06-01', 'is_completed' => false]);
        $this->put('/tasks/' . $task->id, ['title' => 'Tugas Diperbarui', 'due_date' => '2026-06-05']);
        $this->assertDatabaseHas('tasks', ['title' => 'Tugas Diperbarui']);
    }

    public function test_uncompleted_task_can_be_deleted()
    {
        // Mengetes fitur hapus hanya untuk tugas yang belum selesai
        $task = Task::create(['title' => 'Tugas Hapus', 'due_date' => '2026-06-01', 'is_completed' => false]);
        $this->delete('/tasks/' . $task->id);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_user_can_complete_task()
    {
        // Mengetes perubahan status tugas menjadi selesai (true)
        $task = Task::create(['title' => 'Tugas Selesai', 'due_date' => '2026-06-01', 'is_completed' => false]);
        $this->patch('/tasks/' . $task->id . '/complete');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'is_completed' => 1]);
    }

    public function test_user_can_view_history_and_report_pages()
    {
        // Memastikan halaman riwayat dan laporan merespons dengan baik
        $this->get('/history')->assertStatus(200);
        $this->get('/report')->assertStatus(200);
    }
}
