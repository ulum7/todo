<?php

namespace App\Http\Controllers;

// app/Http/Controllers/TaskController.php

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Menampilkan daftar tasks
    public function index()
    {
        $tasks = Task::orderBy('created_at', 'asc')->get();
        return view('tasks.index', compact('tasks'));
    }

    // Menyimpan task baru
    public function store(Request $request)
    {
        // Validasi
        $request->validate(['name' => 'required|max:255']);

        // Simpan ke database
        Task::create(['name' => $request->name]);

        return redirect('/')->with('success', 'Task berhasil ditambahkan!');
    }

    // Contoh untuk menghapus
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect('/')->with('success', 'Task berhasil dihapus!');
    }
    
    // (Anda juga perlu menambahkan logika untuk Update/edit)
}