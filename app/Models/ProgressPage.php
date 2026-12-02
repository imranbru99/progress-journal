<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressPage extends Model
{
    protected $table = 'progress_pages';

    protected $fillable = ['for_date', 'moved', 'stuck', 'number'];

    protected $casts = ['for_date' => 'date'];
}
