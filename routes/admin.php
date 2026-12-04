<?php

use Illuminate\Support\Facades\Route;

/*
| Dashboard routes (prefix /dashboard, names admin.*). Screens are added task by task.
*/
Route::livewire('/', \App\Livewire\Admin\Home::class)->name('home');

// Theme choice from the top bar (light | dark | system), saved on the user.
Route::post('/theme', function (\Illuminate\Http\Request $request) {
    $data = $request->validate(['theme' => ['required', 'in:light,dark,system']]);
    $request->user()->update(['theme' => $data['theme']]);

    return response()->noContent();
})->name('theme');
Route::get('/requests/{bookingRequest}', fn () => abort(404))->name('requests.show');
