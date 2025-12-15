<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- AJOUTÉ
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory; // <--- AJOUTÉ

    protected $fillable = [
        'name',
        'email',
        'message',
        'sent_at',
    ];


    public $timestamps = false;
}
