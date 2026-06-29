<?php

use Illuminate\Support\Facades\Route;

Route::get("/", [\App\Http\Controllers\HomeController::class, "index"]);



Route::get('/login', [\App\Http\Controllers\AuthController::class, "loginPage"]);
Route::post('/login', [\App\Http\Controllers\AuthController::class, "login"]);
Route::get('/register', [\App\Http\Controllers\AuthController::class, "registerPage"]);
Route::post('/register', [\App\Http\Controllers\AuthController::class, "register"]);

Route::middleware(\App\Http\Middleware\CheckUser::class)->group(function () {
    Route::get("/logout", [\App\Http\Controllers\AuthController::class, "logout"]);
    Route::get("/profile", [\App\Http\Controllers\ProfileController::class, "index"]);
    Route::patch("/profile/edit", [\App\Http\Controllers\ProfileController::class, "update"]);
    Route::get("/stickers/{sticker}/download", [\App\Http\Controllers\StickerController::class, "downloadFile"]);
});


Route::middleware(\App\Http\Middleware\CheckAdmin::class)->group(function () {
   Route::get("/admin", [\App\Http\Controllers\AdminController::class, "index"]);
   Route::get("/admin/stickers/create", [\App\Http\Controllers\StickerController::class, "create"]);
   Route::post("/admin/stickers/create", [\App\Http\Controllers\StickerController::class, "store"]);

   Route::get("/stickers/{sticker}/edit", [\App\Http\Controllers\StickerController::class, "edit"]);
   Route::patch("/stickers/{sticker}/edit", [\App\Http\Controllers\StickerController::class, "update"]);

   Route::patch("/users/{user}/changeStatus", [\App\Http\Controllers\AdminController::class, "changeUserStatus"]);
   Route::delete("/stickers/{sticker}", [\App\Http\Controllers\StickerController::class, "destroy"]);
});
