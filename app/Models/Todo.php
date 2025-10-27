<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Todo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'due_at',
        'is_done'
    ];

    protected $casts = [
        'is_done' => 'boolean',
        'due_at' => 'datetime'
    ];
}
