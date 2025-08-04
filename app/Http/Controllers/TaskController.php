<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('date') && $request->date !== '') {
            try {
                $date = Carbon::createFromFormat('Y-m-d', $request->date);
                $query->whereDate('date', $date);
            } catch (\Exception $e) {
                // Invalid date format, bisa log error kalau perlu
            }
        }

        $tasks = $query->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'date'        => 'nullable|date',
            'status'      => 'required|string|in:penting,kurang penting,tidak penting',
        ]);

        Task::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'date'         => $request->date,
            'status'       => $request->status,
            'is_completed' => $request->has('is_completed'),
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task berhasil ditambahkan!');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'date'        => 'nullable|date',
            'status'      => 'required|string|in:penting,kurang penting,tidak penting',
        ]);

        $task->update([
            'title'        => $request->title,
            'description'  => $request->description,
            'date'         => $request->date,
            'status'       => $request->status,
            'is_completed' => $request->has('is_completed'),
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task berhasil diperbarui!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task berhasil dihapus!');
    }
}
