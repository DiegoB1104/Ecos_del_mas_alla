<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParanormalController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ChapterController;
use App\Http\Controllers\Admin\GalleryImageController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

Route::get('/', [ParanormalController::class, 'index'])->name('home');
Route::get('/banda', [ParanormalController::class, 'banda'])->name('banda');
Route::get('/galeria', [ParanormalController::class, 'galeria'])->name('galeria');

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Dashboard redirige según rol
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin() 
            ? redirect()->route('admin.dashboard')
            : redirect()->route('editor.dashboard');
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Rutas de Administración (Requieren rol admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:' . User::ROLE_ADMIN])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::post('/chapters', [ChapterController::class, 'store'])->name('chapters.store');
    Route::delete('/chapters/{chapter}', [ChapterController::class, 'destroy'])->name('chapters.destroy');

    Route::post('/gallery-images', [GalleryImageController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery-images/{galleryImage}', [GalleryImageController::class, 'destroy'])->name('gallery.destroy');

    Route::patch('/usuarios/{usuario}/role', [UserManagementController::class, 'updateRole'])->name('usuarios.update-role');
    Route::post('/usuarios/{usuario}/privileges', [UserManagementController::class, 'togglePrivileges'])->name('usuarios.toggle-privileges');
    Route::delete('/usuarios/{usuario}', [UserManagementController::class, 'destroy'])->name('usuarios.destroy');
});

/*
|--------------------------------------------------------------------------
| Rutas de Editor (Requieren rol editor)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:'.User::ROLE_EDITOR])->prefix('editor')->name('editor.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard', [
            'stats' => [
                'total_usuarios' => User::count(),
                'usuarios_admin' => User::where('role', User::ROLE_ADMIN)->count(),
                'usuarios_editor' => User::where('role', User::ROLE_EDITOR)->count(),
                'editores_con_privilegios' => User::where('role', User::ROLE_EDITOR)
                    ->where('admin_privileges', true)
                    ->count(),
            ],
            'usuariosRecientes' => User::latest()->limit(10)->get()
        ]);
    })->name('dashboard');
});
