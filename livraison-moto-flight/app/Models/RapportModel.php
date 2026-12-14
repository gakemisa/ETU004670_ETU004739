<?php
namespace App\Models;

use PDO;

/** Requêtes des rapports (bénéfices, pannes, salaires). Aucune donnée n'est écrite ici. */
class RapportModel
{
    // Nombre de jours de travail par mois, pour le taux de pannes
    public const JOURS_TRAVAILLES = 25;

    public function __construct(private PDO $db) {}

    // 1. Liste par jour : moto, livreur, kilomètres, recette, carburant
    public function journalier(): array
    {
        $sql = <<<'SQL'
SELECT substr(t.date_debut, 1, 10) AS jour,
       m.immatriculation AS moto,
       l.nom || ' ' || l.prenom AS livreur,
       SUM(di.km) AS km,
       SUM(t.recette) AS recette,
       SUM(t.carburant) AS carburant
FROM tournee t
JOIN moto m ON m.id = t.moto_id
JOIN livreur l ON l.id = t.livreur_id
JOIN distance di ON di.depot_id = t.depot_id AND di.zone_id = t.zone_id
GROUP BY jour, m.id, l.id
ORDER BY jour, moto, livreur
SQL;
        return $this->db->query($sql)->fetchAll();
    }

    // 2. Bénéfice total par moto (bénéfice d'une tournée = recette - carburant)
    public function beneficesParMoto(): array
    {
        $sql = <<<'SQL'
SELECT m.immatriculation AS moto,
       SUM(t.recette - t.carburant) AS benefice
FROM tournee t
JOIN moto m ON m.id = t.moto_id
GROUP BY m.id
ORDER BY benefice DESC
SQL;
        return $this->db->query($sql)->fetchAll();
    }

    // 3. Bénéfice total par jour
    public function beneficesParJour(): array
    {
        $sql = <<<'SQL'
SELECT substr(t.date_debut, 1, 10) AS jour,
       SUM(t.recette - t.carburant) AS benefice
FROM tournee t
GROUP BY jour
ORDER BY jour
SQL;
        return $this->db->query($sql)->fetchAll();
    }

    // 4. La tournée la plus rentable de chaque jour
    public function tourneesPlusRentablesParJour(): array
    {
        $sql = <<<'SQL'
SELECT jour, moto, livreur, zone, benefice
FROM (
    SELECT substr(t.date_debut, 1, 10) AS jour,
           m.immatriculation AS moto,
           l.nom || ' ' || l.prenom AS livreur,
           z.nom AS zone,
           (t.recette - t.carburant) AS benefice,
           ROW_NUMBER() OVER (
               PARTITION BY substr(t.date_debut, 1, 10)
               ORDER BY (t.recette - t.carburant) DESC, t.id
           ) AS rang
    FROM tournee t
    JOIN moto m ON m.id = t.moto_id
    JOIN livreur l ON l.id = t.livreur_id
    JOIN zone z ON z.id = t.zone_id
)
WHERE rang = 1
ORDER BY jour
SQL;
        return $this->db->query($sql)->fetchAll();
    }

    // Taux de pannes d'un mois ('AAAA-MM') pour chaque moto
    // jours_panne = nombre de jours du mois pendant lesquels la moto était en panne
    // taux = jours_panne / 25 * 100
    public function tauxPannesParMois(string $mois): array
    {
        $sql = <<<'SQL'
WITH bornes AS (
    SELECT date(:mois1 || '-01') AS debut,
           date(:mois2 || '-01', '+1 month', '-1 day') AS fin
)
SELECT m.immatriculation AS moto,
       COALESCE(SUM(
           MAX(0, julianday(MIN(p.date_fin, b.fin)) - julianday(MAX(p.date_debut, b.debut)) + 1)
       ), 0) AS jours_panne
FROM moto m
CROSS JOIN bornes b
LEFT JOIN panne p ON p.moto_id = m.id
                 AND p.date_debut <= b.fin
                 AND p.date_fin >= b.debut
GROUP BY m.id
ORDER BY m.immatriculation
SQL;
        $st = $this->db->prepare($sql);
        $st->execute([':mois1' => $mois, ':mois2' => $mois]);

        return array_map(function (array $ligne): array {
            $ligne['taux'] = round($ligne['jours_panne'] * 100 / self::JOURS_TRAVAILLES, 2);
            return $ligne;
        }, $st->fetchAll());
    }

    // Salaire journalier de chaque livreur
    // versement = recettes de la moto pour la journée
    // taux 25 % si versement >= versement minimum de la moto, sinon 8 %
    // le taux utilisé est celui qui était en vigueur à la date du jour (taux_salaire.date_effet)
    public function salairesJournaliers(): array
    {
        $sql = <<<'SQL'
WITH recettes AS (
    SELECT substr(t.date_debut, 1, 10) AS jour,
           t.livreur_id,
           t.moto_id,
           SUM(t.recette) AS versement
    FROM tournee t
    GROUP BY jour, t.livreur_id, t.moto_id
),
calcul AS (
    SELECT r.jour,
           r.livreur_id,
           r.versement,
           m.versement_min,
           (SELECT s.taux_atteint FROM taux_salaire s
             WHERE s.date_effet <= r.jour
             ORDER BY s.date_effet DESC LIMIT 1) AS taux_atteint,
           (SELECT s.taux_non_atteint FROM taux_salaire s
             WHERE s.date_effet <= r.jour
             ORDER BY s.date_effet DESC LIMIT 1) AS taux_non_atteint
    FROM recettes r
    JOIN moto m ON m.id = r.moto_id
),
salaire AS (
    SELECT jour,
           livreur_id,
           versement,
           CASE WHEN versement >= versement_min THEN taux_atteint
                ELSE taux_non_atteint END AS taux
    FROM calcul
)
SELECT s.jour,
       l.nom || ' ' || l.prenom AS livreur,
       SUM(s.versement) AS versement,
       SUM(s.versement * s.taux) AS salaire
FROM salaire s
JOIN livreur l ON l.id = s.livreur_id
GROUP BY s.jour, s.livreur_id
ORDER BY s.jour, livreur
SQL;
        return $this->db->query($sql)->fetchAll();
    }
}
