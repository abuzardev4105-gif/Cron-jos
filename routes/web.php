<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



/*
commands:
first in routes/console.php I add hourly

php artisan schedule:list
php artisan make:command DeleteOldPost
php artisan schedule:work

*/
