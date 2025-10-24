<?php
use App\Http\Controllers\BookDataController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProfileController;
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

Route::get('/dashboard', function () {
        $books = DB::table('books')
        ->orderBy('amount', 'DESC')
        ->get();
        return view('books.index', compact('books'));
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


});


// ✅ Suppliers routes
Route::resource('suppliers', SupplierController::class);


// Group all book routes under /books prefix
Route::prefix('books')->group(function () {
    Route::get('/', [BookDataController::class, 'index'])->name('books.index');
    Route::get('/create', [BookDataController::class, 'create'])->name('books.create');
    Route::post('/', [BookDataController::class, 'store'])->name('books.store');
    Route::put('/{id}', [BookDataController::class, 'update'])->name('books.update');
    Route::delete('/{id}', [BookDataController::class, 'destroy'])->name('books.delete');
    Route::get('/mycomponent', [BookDataController::class, 'mycomponent'])->name('books.mycomponent');
});


require __DIR__.'/auth.php';
