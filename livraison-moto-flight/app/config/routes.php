<?php


use App\Controllers\TourneeController;
use App\Controllers\PanneController;
use App\Controllers\MotoController;
use App\Controllers\RapportController;
use App\Controllers\SalaireController;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// Tournées : saisie par tournée
Flight::route('GET /',                    [TourneeController::class, 'index']);
Flight::route('GET /tournees',            [TourneeController::class, 'index']);
Flight::route('POST /tournees',           [TourneeController::class, 'store']);

// Motos : versement minimum par moto
Flight::route('GET /motos',               [MotoController::class, 'index']);
Flight::route('POST /motos/@id:[0-9]+/versement', [MotoController::class, 'versement']);

// Pannes, motos disponibles, taux de pannes
Flight::route('GET /pannes',              [PanneController::class, 'index']);
Flight::route('POST /pannes',             [PanneController::class, 'store']);

// Rapports : questions 1 à 4 du TP
Flight::route('GET /rapports/journalier', [RapportController::class, 'journalier']);
Flight::route('GET /rapports/benefices',  [RapportController::class, 'benefices']);

// Salaires des livreurs et taux (avec date d'effet)
Flight::route('GET /salaires',            [SalaireController::class, 'index']);
Flight::route('POST /salaires/taux',      [SalaireController::class, 'storeTaux']);
