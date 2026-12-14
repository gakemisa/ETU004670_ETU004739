<?php
namespace App\Models;

use PDO;

/** Tables depot, zone : listes pour les formulaires. */
class DistanceModel
{
    public function __construct(private PDO $db) {}

    public function depots(): array
    {
        return $this->db->query('SELECT id, nom FROM depot ORDER BY nom')->fetchAll();
    }

    public function zones(): array
    {
        return $this->db->query('SELECT id, nom FROM zone ORDER BY nom')->fetchAll();
    }
}
