<?php

use App\Models\Partition;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $partitions = Partition::orderByDesc('popularity')->take(6)->get();

    return view('accueil', compact('partitions'));
});
