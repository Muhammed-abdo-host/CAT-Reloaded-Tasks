<?php

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Model;
use Override;

class Task extends Model
{
    //
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
    ];
    protected $attributes = [
        'status'=>TaskStatus::Pending->value,
    ];

    protected function casts()
    {
        return [
            'status'=>TaskStatus::class,
            'priority'=>TaskPriority::class,
            'due_date'=> 'date:Y-m-d',
        ];
    }
}
