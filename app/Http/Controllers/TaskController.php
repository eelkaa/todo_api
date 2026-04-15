<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Получить список всех задач
    public function index()
    {
        return Task::all();
    }

    // Создать новую задачу
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'boolean',
        ]);

        $task = Task::create($validated);
        return response()->json($task, 201);
    }

    // Показать конкретную задачу
    public function show(Task $task)
    {
        return $task;
    }

    // Обновить задачу
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'boolean',
        ]);

        $task->update($validated);
        return response()->json($task, 200);
    }

    // Удалить задачу
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(null, 204);
    }
}
