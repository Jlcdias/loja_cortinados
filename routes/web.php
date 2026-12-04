<?php

use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CurtainController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Models\Collection;
use App\Models\Curtain;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =========================================================================
// ROTAS DE CORTINADOS / ARTIGOS (Curtain)
// =========================================================================
Route::get('/', [CurtainController::class, 'index'])->name('curtains.index');
Route::get('/cortinados/create', [CurtainController::class, 'create'])->middleware('auth')->name('curtains.create');
Route::get('/cortinados/edit/{id}', [CurtainController::class, 'edit'])->middleware('auth')->name('curtains.edit');
Route::get('/cortinados/{id}', [CurtainController::class, 'show'])->name('curtains.show');
Route::post('/cortinados/store', [CurtainController::class, 'store'])->middleware('auth')->name('curtains.store');
Route::put('/cortinados/update/{id}', [CurtainController::class, 'update'])->middleware('auth')->name('curtains.update');
Route::delete('/cortinados/{id}', [CurtainController::class, 'destroy'])->middleware('auth')->name('curtains.destroy');

// =========================================================================
// ROTAS DE COLEÇÕES / CATEGORIAS (Collection)
// =========================================================================
Route::get('/colecoes', [CollectionController::class, 'index'])->name('collections.index');
Route::get('/colecoes/create', [CollectionController::class, 'create'])->middleware('auth')->name('collections.create');
Route::get('/colecoes/edit/{id}', [CollectionController::class, 'edit'])->middleware('auth')->name('collections.edit');
Route::get('/colecoes/{id}/cortinados', [CurtainController::class, 'indexByCollection'])->name('collections.curtains');
Route::get('/colecoes/{id}', [CollectionController::class, 'show'])->name('collections.show');
Route::post('/colecoes/store', [CollectionController::class, 'store'])->middleware('auth')->name('collections.store');
Route::put('/colecoes/update/{id}', [CollectionController::class, 'update'])->middleware('auth')->name('collections.update');
Route::delete('/colecoes/{id}', [CollectionController::class, 'destroy'])->middleware('auth')->name('collections.destroy');

// =========================================================================
// ROTAS DE ENCOMENDAS / COMPRAS (Order)
// =========================================================================
Route::get('/encomendas', [OrderController::class, 'index'])->middleware('auth')->name('orders.index');
Route::post('/encomendas/store/{c_id}', [OrderController::class, 'store'])->middleware('auth')->name('orders.store');

// =========================================================================
// PÁGINA PÚBLICA DE CONTACTOS + ENVIO DE EMAIL
// =========================================================================
Route::get('/contactos', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contactos', [ContactController::class, 'send'])->name('contact.send');

// =========================================================================
// PAINEL DE CONTROLO (DASHBOARD) E PERFIL
// =========================================================================
Route::get('/dashboard', function () {
    $totalCortinados = Curtain::count();
    $totalColecoes = Collection::count();
    $minhasEncomendas = Auth::user()->isAdmin ? 0 : Auth::user()->orders()->count();

    return view('dashboard', [
        'totalCortinados' => $totalCortinados,
        'totalColecoes' => $totalColecoes,
        'minhasEncomendas' => $minhasEncomendas,
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
