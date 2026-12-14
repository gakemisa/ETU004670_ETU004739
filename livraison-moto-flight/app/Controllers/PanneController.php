<?php
namespace App\Controllers;

use App\Models\MotoModel;
use App\Models\PanneModel;
use App\Models\RapportModel;
use Flight;

class PanneController
{
    public function index(): void
    {
        $this->afficher(null);
    }

    public function store(): void
    {
        $d = Flight::request()->data;
        $erreur = (new PanneModel(Flight::db()))->inserer(
            (int) $d->moto_id,
            (string) $d->date_debut,
            (string) $d->date_fin
        );
        if ($erreur !== null) {
            $this->afficher($erreur);
            return;
        }
        Flight::redirect('/pannes');
    }

    private function afficher(?string $erreur): void
    {
        $db = Flight::db();
        $q = Flight::request()->query;
        $date = (string) $q->date;   // jour pour les motos disponibles (AAAA-MM-JJ)
        $mois = (string) $q->mois;   // mois pour le taux de pannes (AAAA-MM)

        Flight::render('pannes', [
            'pannes'      => (new PanneModel($db))->findAll(),
            'motos'       => (new MotoModel($db))->findAll(),
            'erreur'      => $erreur,
            'date'        => $date,
            'disponibles' => $date !== '' ? (new PanneModel($db))->motosDisponibles($date) : null,
            'mois'        => $mois,
            'taux'        => $mois !== '' ? (new RapportModel($db))->tauxPannesParMois($mois) : null,
        ]);
    }
}
