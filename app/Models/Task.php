<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = ['title', 'description', 'status', 'project_id'];
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;
    public function project():BelongsTo{
        return $this->belongsTo(Project::class);
    }

    public function user() {
        return $this->belongsToMany(User::class);
    }
}
