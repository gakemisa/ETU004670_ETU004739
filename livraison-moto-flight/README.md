# Livraison moto : Flight MVC + SQLite

## Mise en route
    php database/init.php          # crée database/app.sqlite
    php -S localhost:8000 -t public

Puis ouvrir http://localhost:8000/

## Pages
- /tournees              saisie d'une tournée + liste (bénéfice = recette − carburant)
- /motos                 versement minimum de chaque moto
- /pannes                pannes, motos disponibles à une date, taux de pannes par mois
- /rapports/journalier   question 1 (km, recette, carburant par jour / moto / livreur)
- /rapports/benefices    questions 2, 3, 4 (bénéfice par moto, par jour, tournée la plus rentable)
- /salaires              salaire journalier des livreurs + taux (ajout d'un nouveau taux)

## Où sont les requêtes SQL ?
Dans app/Models/ (une classe par table ; RapportModel regroupe les rapports).
Les taux de salaire se changent sur /salaires : une nouvelle ligne est ajoutée à partir d'une date.
