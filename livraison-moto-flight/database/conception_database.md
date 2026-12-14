# 1. Conception de la base de donnée
- Regle de gestion listée : 
    - Un livreur ne doit jamais changer de moto en cours de tournée
    - Une moto peut etre changer par jour par le livreur
    - La table tournée est donc une reference liant le livreur et la moto
    - Création d'une table livreur et moto

- Modele Logique de Donne :
Soit PRIMARY KEY (PK) et FOREIGN KEY (FK)
```

LIVREUR (id_livreur(PK), nom, prenom)

MOTO (id_moto(PK), immatriculation, modele, versement_minimum)

DEPOT (id_depot(PK), nom, adresse)

ZONE (id_zone(PK), nom)

DISTANCE (id_depot, id_zoneZONE, distance_km , depot(FK), zone(FK))

TOURNEE (id_tournee(PK), date_debut, date_fin, recette, carburant, id_livreur, id_moto, id_depot, id_zone, livreur(FK), moto(FK), depot(FK), zone(FK))

PANNE (id_panne(PK), date_debut, date_fin, id_moto, moto(FK))

SALAIRE_PARAM (id_salaire(PK), pourcentage_superieur, pourcentage_inferieur, date_application)
```