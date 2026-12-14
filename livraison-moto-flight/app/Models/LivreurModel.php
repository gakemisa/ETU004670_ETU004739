<?php
namespace App\Models;

use PDO;

/** Table livreur. */
class LivreurModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT id, nom, prenom FROM livreur ORDER BY nom, prenom')->fetchAll();
    }
}
