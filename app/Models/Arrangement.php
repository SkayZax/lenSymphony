<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arrangement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'file_audio', 'popularity', 'user_id', 'partition_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function partition()
    {
        return $this->belongsTo(Partition::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tracks()
    {
        return $this->belongsToMany(Instrument::class, 'tracks')->withPivot('track_name');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
