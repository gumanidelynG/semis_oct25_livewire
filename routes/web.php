<?php
use Livewire\Livewire;
use App\Livewire\Posts\Table as PostsTable;
use App\Livewire\Users\Table as UsersTable;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Livewire\Posts\Create;

Route::get('/posts/create', Create::class)->name('posts.create');


Route::get('posts', PostsTable::class)->name('posts.index');
Route::get('users', UsersTable::class)->name('users.index');

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
