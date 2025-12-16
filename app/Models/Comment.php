<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- AJOUTÉ
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory; // <--- AJOUTÉ

    protected $fillable = [
        'title',
        'content',
        'rating',
        'user_id',
        'arrangement_id',
    ];

    /**
     * Un commentaire appartient à un utilisateur.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Un commentaire appartient à un arrangement.
     */
    public function arrangement(): BelongsTo
    {
        return $this->belongsTo(Arrangement::class);
    }
}
