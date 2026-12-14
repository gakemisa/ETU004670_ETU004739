<?php
namespace App\Controllers;

use App\Models\RapportModel;
use App\Models\TauxSalaireModel;
use Flight;

class SalaireController
{
    public function index(): void
    {
        $this->afficher(null);
    }

    // Ajoute un nouveau taux à partir d'une date : les salaires déjà calculés ne changent pas
    public function storeTaux(): void
    {
        $d = Flight::request()->data;
        // La saisie est en pourcentage (25 pour 25 %), on stocke une fraction (0.25)
        $erreur = (new TauxSalaireModel(Flight::db()))->inserer(
            (string) $d->date_effet,
            (float) $d->taux_atteint / 100,
            (float) $d->taux_non_atteint / 100
        );
        if ($erreur !== null) {
            $this->afficher($erreur);
            return;
        }
        Flight::redirect('/salaires');
    }

    private function afficher(?string $erreur): void
    {
        $db = Flight::db();
        Flight::render('salaires', [
            'salaires' => (new RapportModel($db))->salairesJournaliers(),
            'taux'     => (new TauxSalaireModel($db))->findAll(),
            'erreur'   => $erreur,
        ]);
    }
}
