<?php
namespace App\Controllers;

use App\Models\DistanceModel;
use App\Models\LivreurModel;
use App\Models\MotoModel;
use App\Models\TourneeModel;
use Flight;

class TourneeController
{
    public function index(): void
    {
        $this->afficher(null);
    }

    public function store(): void
    {
        $d = Flight::request()->data;

        // Le navigateur envoie 2026-12-01T08:00 : on remplace le T par un espace
        $donnees = [
            'moto_id'    => (int) $d->moto_id,
            'livreur_id' => (int) $d->livreur_id,
            'depot_id'   => (int) $d->depot_id,
            'zone_id'    => (int) $d->zone_id,
            'date_debut' => str_replace('T', ' ', (string) $d->date_debut),
            'date_fin'   => str_replace('T', ' ', (string) $d->date_fin),
            'recette'    => (float) $d->recette,
            'carburant'  => (float) $d->carburant,
        ];

        $erreur = (new TourneeModel(Flight::db()))->inserer($donnees);
        if ($erreur !== null) {
            $this->afficher($erreur);
            return;
        }
        Flight::redirect('/tournees');
    }

    private function afficher(?string $erreur): void
    {
        $db = Flight::db();
        Flight::render('tournees', [
            'tournees' => (new TourneeModel($db))->findAll(),
            'motos'    => (new MotoModel($db))->findAll(),
            'livreurs' => (new LivreurModel($db))->findAll(),
            'depots'   => (new DistanceModel($db))->depots(),
            'zones'    => (new DistanceModel($db))->zones(),
            'erreur'   => $erreur,
        ]);
    }
}
