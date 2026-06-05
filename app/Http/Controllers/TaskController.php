<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\User;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('name')->get();

        $tasks = Task::with(['creator', 'assignedUser'])
                ->when(request('search'), function($query){
                    $query->where('title','like', '%'. request('search').'%');
                })
                ->when(request('status'), function ($query) {
                    $query->where('status', request('status'));
                })
                ->when(request('priority'), function ($query) {
                    $query->where('priority', request('priority'));
                })
                ->when(request('assigned_to'), function ($query) {
                    $query->where('assigned_to', request('assigned_to'));
                })
                ->latest()->paginate(10);

        return view('tasks.index', compact('tasks', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();

        return view('tasks.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        Task::create($data);

        // Task::create([
        //     'title'=>$request->title,

        //     'description' => $request->description,

        //     'priority' => $request->priority,

        //     'status' => $request->status,

        //     'due_date' => $request->due_date,

        //     'assigned_to' => $request->assigned_to,

        //     'created_by' => auth()->id(),
        // ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);
        $users = User::all();
        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);
        $task->update([

            'title' => $request->title,

            'description' => $request->description,

            'priority' => $request->priority,

            'status' => $request->status,

            'due_date' => $request->due_date,

            'assigned_to' => $request->assigned_to,
        ]);

        return redirect()
                ->route('tasks.index')
                ->with('success', 'Task Updated Successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()
                ->route('tasks.index')
                ->with('success', 'Task Deleted Successfully');
    }
}
