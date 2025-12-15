<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'composer', 'description', 'genre', 'file_musicxml', 'file_pdf', 'popularity', 'user_id'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function arrangements()
    {
        return $this->hasMany(Arrangement::class);
    }
}
