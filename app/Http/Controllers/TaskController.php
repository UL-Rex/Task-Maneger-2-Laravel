<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::all();
        return view('task.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('task.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:100|unique:tasks",
            "description" => "nullable|string|max:255"
        ]);

        Task::create([
            "title" => $request->title,
            "description" => $request->description
        ]);

        return redirect()->route("tasks.index")->with("success", "Task Created Successfully!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view("task.edit", compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $request->validate([
            "title" => "required|string|max:100|unique:tasks, title," . $task->id,
            "description" => "nullable|string|max:255"
        ]);

        $task->update([
            "title" => $request->title,
            "description" => $request->description,
            "is_completed" => $request->has("is_completed")
        ]);

        return redirect()->route("tasks.index")->with("success", "Task Updated Successfully!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route("tasks.index")->with("success", "Task Deleted Successfully!");
    }
}
