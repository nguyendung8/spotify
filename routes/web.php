<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\SearchController;
use App\Http\Controllers\User\LibraryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SongController;
use App\Http\Controllers\Admin\ArtistController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PlaylistController;
use App\Http\Controllers\Admin\ExportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/library', [LibraryController::class, 'index'])->name('library');
    Route::get('/library/playlists', [LibraryController::class, 'playlists'])->name('library.playlists');
    Route::get('/library/liked-songs', [LibraryController::class, 'likedSongs'])->name('library.liked-songs');
    Route::get('/library/followed-artists', [LibraryController::class, 'followedArtists'])->name('library.followed-artists');

    Route::get('/history', [\App\Http\Controllers\User\HistoryController::class, 'index'])->name('user.history');
    Route::get('/recommendations', [\App\Http\Controllers\User\HistoryController::class, 'recommendations'])->name('user.recommendations');
    Route::post('/history/save', [\App\Http\Controllers\User\HistoryController::class, 'store'])->name('user.history.save');

    Route::get('/profile/edit', [\App\Http\Controllers\User\ProfileController::class, 'edit'])->name('user.profile.edit');
    Route::put('/profile/update', [\App\Http\Controllers\User\ProfileController::class, 'update'])->name('user.profile.update');
    Route::post('/profile/avatar', [\App\Http\Controllers\User\ProfileController::class, 'updateAvatar'])->name('user.profile.update-avatar');
    Route::delete('/profile/avatar', [\App\Http\Controllers\User\ProfileController::class, 'deleteAvatar'])->name('user.profile.delete-avatar');
    Route::put('/profile/password', [\App\Http\Controllers\User\ProfileController::class, 'updatePassword'])->name('user.profile.update-password');

    Route::get('/user/playlists-list', function() {
        return response()->json(auth()->user()->playlists()->withCount('songs')->get());
    });

    Route::get('/playlists/create', [\App\Http\Controllers\User\PlaylistController::class, 'create'])->name('user.playlists.create');
    Route::post('/playlists', [\App\Http\Controllers\User\PlaylistController::class, 'store'])->name('user.playlists.store');
    Route::get('/playlists/{playlist}', [\App\Http\Controllers\User\PlaylistController::class, 'show'])->name('user.playlists.show');
    Route::get('/playlists/{playlist}/edit', [\App\Http\Controllers\User\PlaylistController::class, 'edit'])->name('user.playlists.edit');
    Route::put('/playlists/{playlist}', [\App\Http\Controllers\User\PlaylistController::class, 'update'])->name('user.playlists.update');
    Route::delete('/playlists/{playlist}', [\App\Http\Controllers\User\PlaylistController::class, 'destroy'])->name('user.playlists.destroy');
    Route::post('/playlists/{playlist}/add-song', [\App\Http\Controllers\User\PlaylistController::class, 'addSong']);
    Route::delete('/playlists/{playlist}/songs/{song}', [\App\Http\Controllers\User\PlaylistController::class, 'removeSong']);

    Route::post('/like/toggle', [\App\Http\Controllers\User\LikeController::class, 'toggle']);
    Route::get('/like/check', [\App\Http\Controllers\User\LikeController::class, 'check']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('songs', SongController::class)->except(['show']);
    Route::resource('artists', ArtistController::class)->except(['show']);
    Route::resource('albums', AlbumController::class)->except(['show']);

    Route::get('genres', [GenreController::class, 'index'])->name('genres.index');
    Route::post('genres', [GenreController::class, 'store'])->name('genres.store');
    Route::put('genres/{genre}', [GenreController::class, 'update'])->name('genres.update');
    Route::delete('genres/{genre}', [GenreController::class, 'destroy'])->name('genres.destroy');

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('playlists', [PlaylistController::class, 'index'])->name('playlists.index');
    Route::get('playlists/{playlist}', [PlaylistController::class, 'show'])->name('playlists.show');
    Route::delete('playlists/{playlist}', [PlaylistController::class, 'destroy'])->name('playlists.destroy');

    Route::get('export', [ExportController::class, 'index'])->name('export');
    Route::get('export/{type}', [ExportController::class, 'export'])->name('export.download');
});
