<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Comment;
use App\Models\User;

class Task extends Model
{
     protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'created_by',
        'assigned_to',
    ];

     protected $casts = [
        'due_date' => 'date',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    // ---------- applying styles -----------------

    public function getStatusColorAttribute()
{
    return match ($this->status) {

        'pending' => 'bg-orange-400',

        'in_progress' => 'bg-blue-400',

        'approved' => 'bg-green-400',

        'rejected' => 'bg-red-400',

        'completed' => 'bg-emerald-400',

        default => 'bg-gray-400',
    };
}
}
