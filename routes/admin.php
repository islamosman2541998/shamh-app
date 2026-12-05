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

Route::middleware('permission:services.manage')->group(function () {
    Route::livewire('/services', \App\Livewire\Admin\Services\Index::class)->name('services.index');
    Route::livewire('/services/create', \App\Livewire\Admin\Services\Form::class)->name('services.create');
    Route::livewire('/services/{service}/edit', \App\Livewire\Admin\Services\Form::class)->name('services.edit');
    Route::livewire('/categories', \App\Livewire\Admin\Categories\Index::class)->name('categories.index');
});
Route::livewire('/faqs', \App\Livewire\Admin\Faqs\Index::class)->middleware('permission:faqs.manage')->name('faqs.index');
Route::livewire('/gallery', \App\Livewire\Admin\Gallery\Index::class)->middleware('permission:gallery.manage')->name('gallery.index');
Route::livewire('/menus', \App\Livewire\Admin\Menus\Index::class)->middleware('permission:menus.manage')->name('menus.index');
Route::middleware('permission:pages.edit')->group(function () {
    Route::livewire('/pages', \App\Livewire\Admin\Pages\Index::class)->name('pages.index');
    Route::livewire('/pages/{page:key}', \App\Livewire\Admin\Pages\Edit::class)->name('pages.edit');
});
Route::livewire('/settings', \App\Livewire\Admin\Settings\Index::class)->middleware('permission:settings.manage')->name('settings');
Route::livewire('/users', \App\Livewire\Admin\Users\Index::class)->middleware('permission:users.manage')->name('users.index');
Route::livewire('/roles', \App\Livewire\Admin\Roles\Index::class)->middleware('permission:roles.manage')->name('roles.index');
Route::livewire('/activity-log', \App\Livewire\Admin\ActivityLog\Index::class)->middleware('permission:logs.view')->name('logs.index');
Route::livewire('/trash', \App\Livewire\Admin\Trash\Index::class)->middleware('permission:trash.manage')->name('trash.index');
Route::livewire('/profile', \App\Livewire\Admin\Profile::class)->name('profile');
Route::livewire('/notifications', \App\Livewire\Admin\NotificationsPage::class)->name('notifications');
