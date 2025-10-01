<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/'.config('admin.route.prefix'));
});

Route::fallback(function () {
    return redirect('/'.config('admin.route.prefix'));
});
