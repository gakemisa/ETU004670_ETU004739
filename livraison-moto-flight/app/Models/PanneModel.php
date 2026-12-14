<?php
namespace App\Models;

use PDO;

/** Table panne : périodes pendant lesquelles une moto était en panne. */
class PanneModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        $sql = <<<'SQL'
SELECT p.id, p.date_debut, p.date_fin, m.immatriculation AS moto
FROM panne p
JOIN moto m ON m.id = p.moto_id
ORDER BY p.date_debut DESC
SQL;
        return $this->db->query($sql)->fetchAll();
    }

    // Renvoie un message d'erreur, ou null si la panne est enregistrée
    public function inserer(int $motoId, string $debut, string $fin): ?string
    {
        if ($fin < $debut) {
            return 'La date de fin doit être après la date de début.';
        }
        // Pas deux pannes qui se chevauchent pour la même moto (sinon les jours seraient comptés deux fois)
        $sql = <<<'SQL'
SELECT COUNT(*) FROM panne
WHERE moto_id = :moto AND date_debut <= :fin AND date_fin >= :debut
SQL;
        $st = $this->db->prepare($sql);
        $st->execute([':moto' => $motoId, ':debut' => $debut, ':fin' => $fin]);
        if ((int) $st->fetchColumn() > 0) {
            return 'Cette moto a déjà une panne sur cette période.';
        }
        $this->db->prepare('INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (?, ?, ?)')
                 ->execute([$motoId, $debut, $fin]);
        return null;
    }

    // Motos qui n'ont pas de panne le jour demandé (date au format AAAA-MM-JJ)
    public function motosDisponibles(string $date): array
    {
        $sql = <<<'SQL'
SELECT m.id, m.immatriculation
FROM moto m
WHERE NOT EXISTS (
    SELECT 1 FROM panne p
    WHERE p.moto_id = m.id AND :date BETWEEN p.date_debut AND p.date_fin
)
ORDER BY m.immatriculation
SQL;
        $st = $this->db->prepare($sql);
        $st->execute([':date' => $date]);
        return $st->fetchAll();
    }
}
