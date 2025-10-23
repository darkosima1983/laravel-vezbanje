<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OceneController;
use App\Models\Ocena;
Route::get('/', function () {
   // $ocene = Ocena::all();
    //return view('welcome', compact('ocene'));
    return view('welcome');
});
Route::get('/ocene', [OceneController::class, 'getAllOcene']);
Route::get('/admin/add-ocene', [OceneController::class, 'index']);
Route::post('/admin/send-ocene', [OceneController::class, 'sendOcene']);