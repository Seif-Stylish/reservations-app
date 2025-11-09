<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationsController;
use Illuminate\Support\Facades\Auth;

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

/*
Route::get('/', function () {
    return view('welcome');
});
*/


Route::get("/book/{id}" , [ReservationsController::class , "book"])->middleware("auth")->name("book");
Route::get("/table" , [ReservationsController::class , "table"])->middleware(["auth" , "isUser"])->name("table");
Route::get("/" , [ReservationsController::class , "x"])->middleware(["auth" , "isUser"])->name("x");
Route::get("/admin" , [ReservationsController::class , "admin"])->middleware(["auth" , "isAdmin"])->name("admin");
Route::post("/book_post/{a_id}" , [ReservationsController::class , "book_post"])->middleware("auth")->name("book_post");
Route::get("/reservations" , [ReservationsController::class , "reservations"])->middleware("auth")->name("reservations");
Route::get("/reservation_details/{id}" , [ReservationsController::class , "reservation_details"])->middleware("auth")->name("reservation_details");
// book_post
Route::get("/edit/{id}" , [ReservationsController::class , "edit"])->middleware("auth")->name("edit");
Route::post("/update/{id}" , [ReservationsController::class , "update"])->middleware("auth")->name("update");
Route::post("/confirm/{id}" , [ReservationsController::class , "confirm"])->middleware(["auth" , "isAdmin"])->name("confirm");
//Route::post("/reject/{id}" , [ReservationsController::class , "reject"])->middleware(["auth" , "isAdmin"])->name("reject");
Route::get("/mark_as_pick_up/{id}" , [ReservationsController::class , "mark_as_pick_up"])->middleware("auth")->name("mark_as_pick_up");
Route::get("/blacklist/{id}" , [ReservationsController::class , "blacklist"])->middleware("auth")->name("blacklist");





Route::post("/update-reservation/{id}", [ReservationsController::class, "updateReservation"])
    ->middleware(["auth", "isUser"])
    ->name("update.reservation");
Route::post('/extend-reservation/{id}', [ReservationsController::class, 'extend'])->middleware(["auth", "isUser"])
    ->name("update.reservation");












Auth::routes();

//Route::get('/home', [App\Http\Controllers\ReservationsController::class, 'table'])->name('table');
