<?php

use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/users', function () {
    return User::all();
});

Route::get('/posts', function () {
    return Post::all();
});
