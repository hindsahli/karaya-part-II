create database kari ;

use kari ;


CREATE TABLE clients (
    id_client VARCHAR(10)  PRIMARY KEY  ,
    nom VARCHAR(30) NOT NULL ,
    prenom VARCHAR(30) NOT NULL ,
    telephone VARCHAR(13) NOT NULL UNIQUE,
    email VARCHAR(50) UNIQUE ,
    ville VARCHAR(30),
    date_permis DATE

);



CREATE TABLE vehicules (
    immatriculation VARCHAR(30) PRIMARY KEY  ,
    marque VARCHAR(30) NOT NULL ,
    modele VARCHAR(30) NOT NULL,
    annee INT NOT NULL,
    carburant VARCHAR(30) NOT NULL,
    couleur VARCHAR(30),
    prix_jour_centimes INT NOT NULL,
    kilometrage INT NOT NULL ,
    CHECK (prix_jour_centimes >= 20000 and prix_jour_centimes <= 80000)
);


CREATE TABLE reservation (
    id_reservation VARCHAR(10) PRIMARY KEY  ,
    id_client VARCHAR(10) NOT NULL,
    immatriculation VARCHAR(30) NOT NULL,
    date_debut DATE NOT NULL ,
    date_fin DATE NOT NULL,
    prix_par_jour INT NOT NULL,
    caution INT NOT NULL,
    statut VARCHAR(30) DEFAULT 'en_attente' NOT NULL,
    date_creation DATETIME NOT NULL,

    UNIQUE (id_client, date_debut),

    CHECK (date_fin > date_debut) ,
    CHECK (caution >= 0 AND caution <= 500000),
    CHECK (prix_par_jour >= 20000 AND prix_par_jour <= 80000) ,

    CONSTRAINT check_statut CHECK (
        statut in (
            'en_attente' ,
            'confirmee',
            'en_cours',
            'terminee',
            'annulee'
        )
    ),
    

    FOREIGN KEY (id_client) REFERENCES clients(id_client),
    FOREIGN KEY (immatriculation) REFERENCES vehicules(immatriculation)
        ON DELETE RESTRICT 
);


CREATE TABLE entretien (
    id_entretien VARCHAR(10)  PRIMARY KEY  ,
    immatriculation VARCHAR(30) NOT NULL,
    le_type VARCHAR(50) NOT NULL,
    date_prevue DATE NOT NULL,
    date_realisee DATE,
    cout_centimes INT NOT NULL,

CHECK (cout_centimes >= 0 ) ,

    FOREIGN KEY (immatriculation)
        REFERENCES vehicules(immatriculation)
);


CREATE TABLE paiement (
    id_paiement VARCHAR(10) PRIMARY KEY  ,
    id_reservation VARCHAR(10) NOT NULL,
    date_paiement DATE NOT NULL,
    montant INT NOT NULL,
    mode VARCHAR(30) NOT NULL,
    CHECK (montant > 0) , 
    CONSTRAINT check_mode CHECK(
        mode in (
            'especes',
            'carte',
            'virement'
            )
    ),
    FOREIGN KEY (id_reservation) REFERENCES reservation(id_reservation)
    ON DELETE CASCADE
);




