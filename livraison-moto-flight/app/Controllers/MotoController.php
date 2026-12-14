<?php
namespace App\Controllers;

use App\Models\MotoModel;
use Flight;

class MotoController
{
    public function index(): void
    {
        Flight::render('motos', ['motos' => (new MotoModel(Flight::db()))->findAll()]);
    }

    // Modifie le versement minimum d'une moto (utilisé pour le salaire des livreurs)
    public function versement(string $id): void
    {
        $montant = (float) Flight::request()->data->versement_min;
        if ($montant < 0) {
            Flight::halt(400, 'Le versement minimum ne peut pas être négatif.');
        }
        (new MotoModel(Flight::db()))->updateVersement((int) $id, $montant);
        Flight::redirect('/motos');
    }
}
