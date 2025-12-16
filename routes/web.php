<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\User\UserDashboardController;


// ======================
// Landing Page
// ======================
Route::get('/', function () {
    return view('welcome');
});

// ======================
// Auth Routes
// ======================
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ======================
// Redirect after login
// ======================
Route::get('/redirect', function () {
    $role = Auth::user()->role ?? null;

    if ($role === 'admin') return redirect('/admin/dashboard');
    if ($role === 'user') return redirect('/user/dashboard');

    return redirect('/login');
});
// ======================
// ADMIN ROUTES
// ======================
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {

    // Dashboard
      Route::get('dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

     Route::get('/transactions', [AdminTransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transactions/{transaction}', [AdminTransactionController::class, 'show'])
        ->name('transactions.show'); 

           Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);



    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit'); // ✅
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');


    // Recipes
    Route::get('/products/{product}/recipes', [ProductController::class, 'recipes'])->name('products.recipes');
    Route::post('/products/{product}/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::put('/products/{product}/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
    Route::delete('/products/{product}/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');

    // Ingredients
    Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients.index');
    Route::get('/ingredients/create', [IngredientController::class, 'create'])->name('ingredients.create');
    Route::post('/ingredients/store', [IngredientController::class, 'store'])->name('ingredients.store');
    Route::get('/ingredients/{ingredient}/edit', [IngredientController::class, 'edit'])->name('ingredients.edit');
    Route::put('/ingredients/{ingredient}', [IngredientController::class, 'update'])->name('ingredients.update');
    Route::delete('/ingredients/{ingredient}', [IngredientController::class, 'destroy'])->name('ingredients.destroy');
});



// ======================
// USER ROUTES
// ======================
Route::prefix('user')->middleware('auth')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

   Route::get('/transactions', [TransactionController::class, 'index'])
    ->name('user.transactions.index');

Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])
    ->name('user.transactions.print');





       Route::get('/cart', [CartController::class, 'cart'])
        ->name('user.cart');

    // Aksi cart
    Route::post('/cart/add/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::post('/cart/decrease/{cart}', [CartController::class, 'decrease'])
        ->name('cart.decrease');

    Route::post('/cart/remove/{cart}', [CartController::class, 'remove'])
        ->name('cart.remove');

     Route::get('/transaction', [TransactionController::class,'create'])
        ->name('transaction.create');

    Route::post('/transaction', [TransactionController::class,'store'])
        ->name('transaction.store');


});

