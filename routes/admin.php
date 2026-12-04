<?php

use Illuminate\Support\Facades\Route;

/*
| Dashboard routes (prefix /dashboard, names admin.*). Screens are added task by task.
*/
Route::get('/', fn () => view('admin.placeholder'))->name('home'); // replaced by the dashboard home in Task 11
Route::get('/requests/{bookingRequest}', fn () => abort(404))->name('requests.show');
