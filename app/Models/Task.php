<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['routine_id', 'title', 'type'];

    public function routine()
    {
        return $this->belongsTo(Routine::class);
    }

    public function logs()
    {
        return $this->hasMany(TaskLog::class);
    }
}
