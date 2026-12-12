<?php

use App\Http\Controllers\Api\MatchController;
use App\Http\Controllers\Api\PriceController;
use App\Http\Controllers\Api\ReservationController;
use Illuminate\Support\Facades\Route;

/*
 * Même contrat que l'ancien backend PHP.
 * Le préfixe /api est ajouté par Laravel.
 */

/* Tarifs des tribunes et de la loge, par sport. */
Route::get('/prices', [PriceController::class, 'index']);
Route::put('/prices', [PriceController::class, 'update']);

/* Matchs : liste, création, modification, suppression. */
Route::get('/matches', [MatchController::class, 'index']);
Route::post('/matches', [MatchController::class, 'store']);
Route::put('/matches/{match}', [MatchController::class, 'update']);
Route::delete('/matches/{match}', [MatchController::class, 'destroy']);

/* Billets de toute la salle, puis billets d'un match, puis vente d'une place. */
Route::get('/reservations', [ReservationController::class, 'index']);
Route::get('/matches/{match}/reservations', [ReservationController::class, 'forMatch']);
Route::post('/matches/{match}/reservations', [ReservationController::class, 'store']);
