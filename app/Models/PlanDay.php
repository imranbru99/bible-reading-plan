<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanDay extends Model
{
    protected $table = 'plan_days';

    protected $fillable = ['plan_name', 'due_on', 'chapters', 'day_no', 'read_done', 'reader', 'margin'];

    protected $casts = ['due_on' => 'date', 'read_done' => 'boolean'];
}
