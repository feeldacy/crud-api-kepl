<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $table = 'assignment';

    protected $fillable = [
        'assignment_name',
        'description',
        'due_date',
        'status_id'
    ];
}
