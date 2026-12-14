<?php
namespace App\Models;

use PDO;

/** Table moto. */
class MotoModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(
            'SELECT id, immatriculation, versement_min FROM moto ORDER BY immatriculation'
        )->fetchAll();
    }

    public function updateVersement(int $id, float $montant): void
    {
        $this->db->prepare('UPDATE moto SET versement_min = ? WHERE id = ?')
                 ->execute([$montant, $id]);
    }
}
