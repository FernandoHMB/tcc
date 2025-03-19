<?php

use App\Http\Controllers\Flow\FlowController;
use App\Http\Controllers\Type\TypeController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Association\AssociationController;
use App\Http\Controllers\Conciliation\ConciliationController;
use App\Http\Controllers\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/profiles', [ProfileController::class, 'index'])->name('myprofile.index');
Route::middleware('auth')->group(function(){
    Route::get('/profile/create', [ProfileController::class, 'create']);
    Route::post('/profile/store', [ProfileController::class, 'store']);
    Route::get('/profile/delete/{id}', [ProfileController::class, 'delete']);
    Route::get('/profile/edit/{id}', [ProfileController::class, 'edit']);
    Route::post('/profile/update', [ProfileController::class, 'update']);

    Route::get('/profile/filter', [ProfileController::class, 'filter'])->name('profile.filter');
});


//Route::get('/flows', [FlowController::class, 'index']);
Route::get('/flows/{filterType}', [FlowController::class, 'index']);
Route::middleware('auth')->group(function(){
    Route::get('/flow/create', [FlowController::class, 'create']);
    Route::post('/flow/store', [FlowController::class, 'store']);
    Route::get('/flow/delete/{id}', [FlowController::class, 'delete']);
    Route::get('/flow/edit/{id}', [FlowController::class, 'edit']);
    Route::post('/flow/update', [FlowController::class, 'update']);
    Route::get('/flow/report', [FlowController::class, 'report']);
    Route::get('/flow/closing/{month}', [FlowController::class, 'closing']);

    Route::get('/flow/filter/{filterType}', [FlowController::class, 'filter']);

});


Route::get('/types/{filterType}', [TypeController::class, 'index']);
Route::middleware('auth')->group(function(){
    Route::get('/type/create', [TypeController::class, 'create']);
    Route::post('/type/store', [TypeController::class, 'store']);
    Route::get('/type/delete/{id}', [TypeController::class, 'delete']);
    Route::get('/type/edit/{id}', [TypeController::class, 'edit']);
    Route::post('/type/update', [TypeController::class, 'update']);

    Route::get('/type/filter/{filterType}', [TypeController::class, 'filter']);
});


Route::get('/categories', [CategoryController::class, 'index']);
Route::middleware('auth')->group(function(){
    Route::get('/category/create', [CategoryController::class, 'create']);
    Route::post('/category/store', [CategoryController::class, 'store']);
    Route::get('/category/delete/{id}', [CategoryController::class, 'delete']);
    Route::get('/category/edit/{id}', [CategoryController::class, 'edit']);
    Route::post('/category/update', [CategoryController::class, 'update']);

    Route::get('/category/filter', [CategoryController::class, 'filter'])->name('category.filter');
});


Route::get('/conciliations', [ConciliationController::class, 'index']);
Route::middleware('auth')->group(function(){
    Route::get('/conciliation/create', [ConciliationController::class, 'create']);
    Route::post('/conciliation/store', [ConciliationController::class, 'store']);
    Route::get('/conciliation/delete/{id}', [ConciliationController::class, 'delete']);
    Route::get('/conciliation/edit/{id}', [ConciliationController::class, 'edit']);
    Route::post('/conciliation/update', [ConciliationController::class, 'update']);
    Route::get('/conciliation/filter', [ConciliationController::class, 'filter'])->name('conciliation.filter');
    
    Route::get('/conciliation/bet', [ConciliationController::class, 'queryBetweenDate']);
});


Route::get('/associations', [AssociationController::class, 'index']);
Route::middleware('auth')->group(function(){
    Route::get('/association/create', [AssociationController::class, 'create']);
    Route::post('/association/store', [AssociationController::class, 'store']);
    Route::get('/association/delete/{id}', [AssociationController::class, 'delete']);
    Route::post('/association/update', [AssociationController::class, 'update']);
    Route::get('/association/edit/{id}', [AssociationController::class, 'edit']);

    Route::get('/association/filter', [AssociationController::class, 'filter'])->name('association.filter');
});



