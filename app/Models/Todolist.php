<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Todolist extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'task', 'is_completed'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
