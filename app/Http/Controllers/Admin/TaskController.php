<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks
     */
    public function index()
    {
        // Load tasks with assigned users
        $tasks = Task::with('users')->get();
        return view('admin.tasks.list', compact('tasks'));
    }

    /**
     * Show the form for creating a new task
     */
    public function create()
    {
        return view('admin.tasks.create');
    }

    /**
     * Store a newly created task
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task = Task::create($request->only('title','description','status'));

        // Redirect to Assign page after creation
        return redirect()->route('admin.tasks.assign', $task->id)
            ->with('success','Task created successfully! You can now assign employees.');
    }

    /**
     * Show the form for editing a task
     */
    public function edit(string $id)
    {
        $task = Task::with('users')->findOrFail($id);
        $employees = User::where('role','employee')->get();
        return view('admin.tasks.edit', compact('task','employees'));
    }

    /**
     * Update the task
     */
    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'user_id' => 'nullable|array',
            'user_id.*' => 'exists:users,id',
        ]);

        // Update task fields
        $task->update($request->only('title','description','status'));

        // Assign users (Many-to-Many)
        $task->users()->sync($request->user_id ?? []);

        return redirect()->route('admin.tasks.list')->with('success','Task updated successfully!');
    }

    /**
     * Delete a task
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->users()->detach(); // Remove all assignments
        $task->delete();

        return redirect()->route('admin.tasks.list')->with('success','Task deleted successfully!');
    }

    /**
     * Show Assign Task form
     */
    public function assignForm(Task $task)
    {
        $employees = User::where('role','employee')->get();
        return view('admin.tasks.assign', compact('task','employees'));
    }

    /**
     * Store assigned employees
     */
    public function assignStore(Request $request, Task $task)
    {
        $request->validate([
            'user_id' => 'required|array',
            'user_id.*' => 'exists:users,id',
        ]);

        // Sync multiple employees
        $task->users()->sync($request->user_id);

        return redirect()->route('admin.tasks.list')->with('success','Task assigned successfully!');
    }
    
}
