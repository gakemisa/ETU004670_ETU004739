<?php
namespace App\Models;

use PDO;

/**
 * Table taux_salaire. On n'ajoute jamais de modification sur une ancienne ligne :
 * un nouveau taux prend effet à une date donnée, les salaires antérieurs restent inchangés.
 */
class TauxSalaireModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT id, date_effet, taux_atteint, taux_non_atteint FROM taux_salaire ORDER BY date_effet DESC'
        )->fetchAll();
    }

    // Renvoie un message d'erreur, ou null si le taux est enregistré
    public function inserer(string $dateEffet, float $atteint, float $nonAtteint): ?string
    {
        if ($atteint < 0 || $atteint > 1 || $nonAtteint < 0 || $nonAtteint > 1) {
            return 'Les taux doivent être compris entre 0 et 100 %.';
        }
        try {
            $this->db->prepare(
                'INSERT INTO taux_salaire (date_effet, taux_atteint, taux_non_atteint) VALUES (?, ?, ?)'
            )->execute([$dateEffet, $atteint, $nonAtteint]);
        } catch (\PDOException $e) {
            return 'Un taux existe déjà pour cette date d\'effet.';
        }
        return null;
    }
}
