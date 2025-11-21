<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PostController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('isAdmin')->group(function () {
        // admin routes for categories
        Route::Post('categories', [CategoryController::class, "store"]);
        Route::put('categories/{id}', [CategoryController::class, "update"]);
        Route::delete('categories/{id}', [CategoryController::class, "destroy"]);

        // delete post 
        Route::delete('adminpost/{id}', [PostController::class, 'destroy']);
        // get all user details 
        Route::get('allusers',[UserController::class,'getAllUsers']);
        
        
    });
    // show categories for users
    Route::get('categories/{id}', [CategoryController::class, "show"]);
    Route::get('categories', [CategoryController::class, "index"]);


    // routes for posts for users 
    // create  post|| get all post || get single post || put post || delete post 
    Route::apiResource('posts', PostController::class);

    // routes for user profile 
    Route::prefix('profile')->group(function () {
        Route::post('/', [ProfileController::class, 'store']);
        Route::get('/{id}', [ProfileController::class, 'show']);
        Route::put('/{id}', [ProfileController::class, 'update']);
    });
    

    // get user
    Route::get('user/{id}', [UserController::class, 'getUser']);
    Route::get('user/{id}/profile',[UserController::class,'getProfile']);
    
    // get all user post
    Route::get('user/{id}/posts', [UserController::class, 'getPosts']);
   
    // favorite  
    Route::post('task/{id}/favorite',[FavoriteController::class,'addToFavorites']);
    Route::delete('task/{id}/favorite',[FavoriteController::class,'removeFromFavorites']);
    Route::get('task/favorite',[FavoriteController::class,'getTaskFavorites']);

    // category Task

    Route::post('posts/{id}/categories',[CategoryController::class,'addCategoriesToPost']); 
    Route::get('posts/{id}/categories',[CategoryController::class,'getPostCategories']); 
    Route::get('categories/{id}/posts',[CategoryController::class,'getCategoriesPosts']); 
    
});