<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Comment;
use App\Notifications\TaskCommentNotification;

class CommentController extends Controller
{
    public function store(Request $request, Task $task){
        $request->validate([
            'comment'=>'required|string|max:1000'
        ]);

        $comment = $task->comments()->create([
            'comments' => $request->comment,
            'user_id' => auth()->id(),
        ]);

        if ($task->creator->id !== auth()->id()) {

            $task->creator->notify(
                new TaskCommentNotification($comment)
            );

        } 
        
        

        return back()
                    ->with('success', 'comment added');
    }

    public function show(Task $task){
        $task->load([
            'creator',
            'assignedUser',
            'comments' => function ($query) {
                $query->latest();
            },
            'comments.user'
        ]);

        return view('tasks.show', compact('task'));
    }
}
