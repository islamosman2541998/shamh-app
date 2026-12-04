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
Route::middleware('permission:requests.view')->group(function () {
    Route::livewire('/requests', \App\Livewire\Admin\Requests\Index::class)->name('requests.index');
    Route::get('/requests/export', \App\Http\Controllers\Admin\RequestExportController::class)->middleware('permission:requests.export')->name('requests.export');
    Route::livewire('/requests/{bookingRequest}', \App\Livewire\Admin\Requests\Show::class)->name('requests.show');
});
