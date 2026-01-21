<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Fillable fields (optional, depends on your setup)
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Relationship: User has many tasks
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
