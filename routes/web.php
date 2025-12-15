<?php

use App\Models\Arrangement;
use App\Models\Partition;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $partitions = Partition::orderByDesc('popularity')->take(6)->get();

    $arrangements = Arrangement::with('partition')->orderByDesc('popularity')->take(4)->get();

    return view('accueil', compact('partitions', 'arrangements'));
});
