<?php

use Illuminate\Support\Facades\Route;
use Modules\Ticketing\Http\Controllers\Public\HomeController;

Route::get('/', HomeController::class)->name('home');
