<?php
namespace App\Models;

use PDO;

/** Table tournee : un aller (dépôt -> zone) puis le retour au dépôt. Tout le SQL des tournées est ici. */
class TourneeModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        $sql = <<<'SQL'
SELECT t.id, t.date_debut, t.date_fin, t.recette, t.carburant,
       m.immatriculation AS moto,
       l.nom || ' ' || l.prenom AS livreur,
       d.nom AS depot, z.nom AS zone, di.km
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN depot d ON d.id = t.depot_id
JOIN zone z ON z.id = t.zone_id
JOIN distance di ON di.depot_id = t.depot_id AND di.zone_id = t.zone_id
ORDER BY t.date_debut DESC
SQL;
        return $this->db->query($sql)->fetchAll();
    }

    // Renvoie un message d'erreur, ou null si la tournée est enregistrée
    public function inserer(array $d): ?string
    {
        if ($d['date_fin'] <= $d['date_debut']) {
            return 'La date de fin doit être après la date de début.';
        }
        if ($d['recette'] < 0 || $d['carburant'] < 0) {
            return 'Les montants ne peuvent pas être négatifs.';
        }
        // Une moto ou un livreur ne peut pas être sur deux tournées qui se chevauchent
        if ($this->chevauche($d['moto_id'], $d['livreur_id'], $d['date_debut'], $d['date_fin'])) {
            return 'La moto ou le livreur est déjà en tournée sur ce créneau.';
        }
        try {
            $this->db->prepare(
                'INSERT INTO tournee (moto_id, livreur_id, depot_id, zone_id, date_debut, date_fin, recette, carburant)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $d['moto_id'], $d['livreur_id'], $d['depot_id'], $d['zone_id'],
                $d['date_debut'], $d['date_fin'], $d['recette'], $d['carburant'],
            ]);
        } catch (\PDOException $e) {
            return 'Enregistrement impossible : trajet sans distance connue ou donnée invalide.';
        }
        return null;
    }

    private function chevauche(int $moto, int $livreur, string $debut, string $fin): bool
    {
        $sql = <<<'SQL'
SELECT COUNT(*) FROM tournee
WHERE (moto_id = :moto OR livreur_id = :livreur)
  AND date_debut < :fin AND date_fin > :debut
SQL;
        $st = $this->db->prepare($sql);
        $st->execute([':moto' => $moto, ':livreur' => $livreur, ':debut' => $debut, ':fin' => $fin]);
        return (int) $st->fetchColumn() > 0;
    }
}
