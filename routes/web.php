<?php

use App\Http\Controllers\PaiementController;
use App\Http\Controllers\clientController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\locationController;
use App\Http\Controllers\vehiculeController;
use App\Models\client;
use Illuminate\Support\Facades\Route;

Route::get('etudiants' ,[ EtudiantController:: class, 'index']);
  
Route::get('/' , function (){
    return view('welcome');
})->name('dashboard');


Route::get('/vehicules', [VehiculeController::class, 'index'])->name('vehicule.index');

Route::get('/clients', [ClientController::class, 'index'])->name('client.index');

Route::get('/locations', [LocationController::class, 'index'])->name('location.index');



Route::get('/client/add', [clientController::class, 'create'])->name('client.create');
Route::post('/client/store', [clientController::class, 'store'])->name('client.store');
Route::get('/clients', [clientController::class, 'index'])->name('client.index');
Route::get('/clients/edit/{id}', [clientController::class, 'edit'])->name('client.edit');
Route::put('/client/update/{id}', [clientController::class, 'update'])->name('client.update');
Route::delete('/client/delete/{id}', [clientController::class, 'destroy'])->name('client.destroy');
    


Route::get('/vehicule/add' , [vehiculeController::class, 'create'])->name('vehicule.create');
Route::post('/vehicule/store' , [vehiculeController::class, 'store'])->name('vehicule.store');
Route::get('/vehicules' , [vehiculeController::class, 'index'])->name('vehicule.index');
Route::get('/vehicules/edit/{id}' , [vehiculeController::class, 'edit'])->name('vehicule.edit');
Route::put('/vehicule/update/{id}' , [vehiculeController::class, 'update'])->name('vehicule.update');
Route::delete('/vehicule/delete/{id}' , [vehiculeController::class, 'destroy'])->name('vehicule.destroy');


Route::get('/location/add' , [locationController::class, 'create'])->name('location.add');
Route::post('/location/store' , [locationController::class, 'store'])->name('location.store');
Route::get('/locations' , [locationController::class, 'index'])->name('location.index');
Route::get('/locations/{id}/show', [locationController::class, 'show'])->name('location.show');
Route::put('/location/{update}' , [locationController::class, 'update'])->name('location.update');
Route::delete('/location/delete/{id}' , [locationController::class, 'destroy'])->name('location.destroy');

Route::get('/paiement/{location}/create', [PaiementController::class,'create' ])->name('paiement.create');
Route::post('/paiement/store' , [PaiementController::class,'store'])->name('paiement.store');
Route::get('/paiements', [PaiementController::class, 'index'])->name('paiement.index');
route::delete('/paiement/{id}' , [PaiementController::class,'dsetroy'])->name('paiement.destroy');
