<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
});

Route::get('/a_propos',function(){
    return view ('a_propos');
});
Route::get('/contact',function(){
    return view ('contact');
});

Route::get('/partitions',function(){
    return view ('partitions');
});


