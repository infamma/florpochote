<?php

use Illuminate\Support\Facades\Route;

// Se importan todos los controladores
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\GalleryController as WebGalleryController;
use App\Http\Controllers\Web\PageController as WebPageController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ImageController as AdminImageController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Web\ReservationController;

/*
|--------------------------------------------------------------------------
| Rutas Web Públicas
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');

Route::get('/galerias', [WebGalleryController::class, 'index'])->name('galleries.index');
Route::get('/galerias/{gallery:slug}', [WebGalleryController::class, 'show'])->name('galleries.show');

Route::get('/p/{page:slug}', [WebPageController::class, 'show'])->name('page.show');

// Rutas para el formulario de reserva
Route::get('/reservar', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservar', [ReservationController::class, 'store'])->name('reservations.store');


/*
|--------------------------------------------------------------------------
| Rutas de Autenticación y Perfil
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| Rutas de Administración
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard principal del administrador
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Rutas para la gestión de Posts (Artículos)
    Route::resource('posts', AdminPostController::class);

    // Rutas para la gestión de Galerías
    Route::resource('galleries', AdminGalleryController::class);

    // Rutas anidadas para la gestión de imágenes dentro de una galería
    Route::post('galleries/{gallery}/images', [AdminImageController::class, 'store'])->name('galleries.images.store');
    Route::delete('images/{image}', [AdminImageController::class, 'destroy'])->name('images.destroy');

    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // Nota: Estas rutas parecen duplicadas de las públicas de arriba, pero bajo el prefijo /admin
    Route::get('/reservar', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservar', [ReservationController::class, 'store'])->name('reservations.store');

    // Rutas para la gestión de Páginas estáticas
    Route::resource('pages', AdminPageController::class);

    Route::resource('services', AdminServiceController::class);

});