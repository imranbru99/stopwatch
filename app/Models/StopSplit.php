<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StopSplit extends Model
{
    protected $table = 'stop_splits';

    protected $fillable = ['label', 'seconds', 'on_date', 'split_note'];

    protected $casts = ['on_date' => 'date'];
}
