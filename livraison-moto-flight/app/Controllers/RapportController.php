<?php
namespace App\Controllers;

use App\Models\RapportModel;
use Flight;

class RapportController
{
    // Question 1 : liste par jour des motos et des livreurs, avec km, recette, carburant
    public function journalier(): void
    {
        Flight::render('rapport_journalier', [
            'lignes' => (new RapportModel(Flight::db()))->journalier(),
        ]);
    }

    // Questions 2, 3 et 4 : bénéfices et tournées les plus rentables
    public function benefices(): void
    {
        $rapport = new RapportModel(Flight::db());
        Flight::render('rapport_benefices', [
            'parMoto'       => $rapport->beneficesParMoto(),
            'parJour'       => $rapport->beneficesParJour(),
            'plusRentables' => $rapport->tourneesPlusRentablesParJour(),
        ]);
    }
}
