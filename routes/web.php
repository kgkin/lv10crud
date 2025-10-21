<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;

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

Route::get('/loans',[LoanController::class,'index']);
Route::get('/loans/create',[LoanController::class,'create']);
Route::get('/loans/store',[LoanController::class,'store']);
Route::get('/loans/{id}/edit',[LoanController::class,'edit']);
Route::put('/loans/{id}',[LoanController::class,'update']);
Route::delete('/loans/{id}',[LoanController::class,'destroy']);
Route::get('/loans/search',[LoanController::class,'search']);