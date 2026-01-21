<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskEditController extends Controller
{
    // Show the edit form
    public function edit(Task $task)
    {
        // Ensure the task belongs to the logged-in user
        if ($task->user_id != Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('tasks.edit', compact('task'));
    }

    // Handle the update request
    public function update(Request $request, Task $task)
    {
        // Ensure the task belongs to the logged-in user
        if ($task->user_id != Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Validate input
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'sometimes|boolean',
        ]);

        // Update the task
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'completed' => $request->has('completed'),
        ]);

        return redirect()->route('dashboard')->with('success', 'Task updated successfully.');
    }
}
