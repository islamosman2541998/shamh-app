<?php

use Illuminate\Support\Facades\Route;

/*
| Dashboard routes (prefix /dashboard, names admin.*). Screens are added task by task.
*/
Route::get('/requests/{bookingRequest}', fn () => abort(404))->name('requests.show');
