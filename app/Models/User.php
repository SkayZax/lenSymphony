<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'email', 'password', 'avatar', 'role', 'email_verified_at'
    ];

    protected $hidden = [
        'password',
    ];

    // Relations
    public function partitions()
    {
        return $this->hasMany(Partition::class);
    }

    public function arrangements()
    {
        return $this->hasMany(Arrangement::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
