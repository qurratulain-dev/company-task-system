<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        return view('employee.dashboard', [
            'assigned'  => $user->tasks()->count(),
            'pending'   => $user->tasks()->where('status','pending')->count(),
            'completed' => $user->tasks()->where('status','completed')->count(),
        ]);
    }

    public function index()
    {
        $tasks = Auth::user()->tasks;
        return view('employee.tasks.list', compact('tasks'));
    }

    public function edit($id)
    {
        $task = Auth::user()->tasks()->where('tasks.id',$id)->firstOrFail();
        return view('employee.tasks.update', compact('task'));
    }

    public function update($id)
    {
        $task = Auth::user()->tasks()->where('tasks.id',$id)->firstOrFail();

        request()->validate([
            'status' => 'required|in:pending,completed'
        ]);

        $task->update(['status'=>request('status')]);

        return redirect()->route('employee.tasks.list');
    }
}
