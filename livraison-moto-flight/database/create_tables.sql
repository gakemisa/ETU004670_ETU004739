CREATE TABLE motos (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    immatriculation VARCHAR(50) ,
);

CREATE TABLE livreurs (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) ,
    prenom VARCHAR(50) 
);

CREATE TABLE depots (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) 
);

CREATE TABLE zones (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) 
);

CREATE TABLE distance (
    id_depots INT  NOT NULL,
    id_zones INT NOT NULL,
    km FLOAT NOT NULL,
    CONSTRAINT fk_depots FOREIGN KEY (id) REFERENCES depots(id), 
    CONSTRAINT fk_zones FOREIGN KEY (id) REFERENCES zones(id)
);

CREATE TABLE tournee (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    id_motos INT NOT NULL,
    id_livreurs INT NOT NULL ,
    id_depots INT NOT NULL,
    id_zones INT NOT NULL,
    date_debut date NOT NULL,          
    date_fin date,            
    recette FLOAT NOT NULL,
    carburant FLOAT NOT NULL,
    CONSTRAINT fk_depots FOREIGN KEY (id) REFERENCES depots(id), 
    CONSTRAINT fk_zones FOREIGN KEY (id) REFERENCES zones(id)
    CONSTRAINT fk_motos FOREIGN KEY (id) REFERENCES motos(id), 
    CONSTRAINT fk_livreurs FOREIGN KEY (id) REFERENCES livreurs(id)
);

CREATE TABLE panne (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    id_moto INT NOT NULL,
    date_debut date NOT NULL,         
    date_fin date NOT NULL,   
    CONSTRAINT fk_motos FOREIGN KEY (id) REFERENCES motos(id), 
);

CREATE TABLE salaire_param (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    pourcentage_sup FLOAT NOT NULL,
    pourcentage_inf FLOAT NOT NULL 
    date_effet date NOT NULL ,   
);
