

-- 1. CREATING DATABASE

CREATE DATABASE kari;

USE kari;


-- 2. CREATING TABLES

CREATE TABLE clients (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(30) NOT NULL,
    prenom VARCHAR(30) NOT NULL,
    telephone VARCHAR(13) NOT NULL UNIQUE,
    email VARCHAR(50) UNIQUE,
    ville VARCHAR(30),
    date_permis DATE
);

CREATE TABLE vehicules (
    immatriculation VARCHAR(30) PRIMARY KEY,
    marque VARCHAR(30) NOT NULL,
    modele VARCHAR(30) NOT NULL,
    annee INT NOT NULL,
    carburant VARCHAR(30) NOT NULL,
    couleur VARCHAR(30),
    prix_jour_centimes INT NOT NULL,
    kilometrage INT NOT NULL,
    CHECK (prix_jour_centimes >= 20000 AND prix_jour_centimes <= 80000)
);

CREATE TABLE reservation (
    id_reservation INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    immatriculation VARCHAR(30) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    prix_par_jour INT NOT NULL,
    caution INT NOT NULL,
    statut VARCHAR(30) DEFAULT 'en_attente' NOT NULL,
    date_creation DATETIME NOT NULL,

    UNIQUE (id_client, date_debut),

    CHECK (date_fin > date_debut),
    CHECK (caution >= 0 AND caution <= 500000),
    CHECK (prix_par_jour >= 20000 AND prix_par_jour <= 80000),

    CONSTRAINT check_statut CHECK (
        statut IN (
            'en_attente',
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
    id_entretien INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(30) NOT NULL,
    le_type VARCHAR(50) NOT NULL,
    date_prevue DATE NOT NULL,
    date_realisee DATE,
    cout_centimes INT NOT NULL,

    CHECK (cout_centimes >= 0),

    FOREIGN KEY (immatriculation)
        REFERENCES vehicules(immatriculation)
);

CREATE TABLE paiement (
    id_paiement INT AUTO_INCREMENT PRIMARY KEY,
    id_reservation INT NOT NULL,
    date_paiement DATE NOT NULL,
    montant INT NOT NULL,
    mode VARCHAR(30) NOT NULL,

    CHECK (montant > 0),

    CONSTRAINT check_mode CHECK (
        mode IN (
            'especes',
            'carte',
            'virement'
        )
    ),

    FOREIGN KEY (id_reservation) REFERENCES reservation(id_reservation)
        ON DELETE CASCADE
);

-- 3. INSERTING TEST DATA

INSERT INTO clients (nom, prenom, telephone, email, ville, date_permis) VALUES
("El Amrani", "Karim", "0612345601", "karim.elamrani@exemple.ma", "Nador", "2015-06-12"),
("Benali", "Sara", "0623456702", "sara.benali@exemple.ma", "Nador", "2019-03-04"),
("Ouazzani", "Mehdi", "0634567803", "mehdi.ouazzani@exemple.ma", "Selouane", "2012-11-20"),
("Haddou", "Nadia", "0645678904", "nadia.haddou@exemple.ma", "Nador", "2020-09-15"),
("Martin", "Julien", "0656789005", "julien.martin@exemple.fr", "Lyon", "2010-01-08"),
("Ait Brahim", "Youssra", "0667890106", "youssra.aitbrahim@exemple.ma", "Zaio", "2018-07-30"),
("Tahiri", "Omar", "0678901207", "omar.tahiri@exemple.ma", "Nador", "2016-05-22"),
("Rahmouni", "Imane", "0689012308", "imane.rahmouni@exemple.ma", "Al Hoceima", "2021-02-11"),
("Garcia", "Lucia", "0690123409", "lucia.garcia@exemple.es", "Malaga", "2014-10-03"),
("Bouzid", "Anas", "0601234510", "anas.bouzid@exemple.ma", "Nador", "2022-12-01");


INSERT INTO vehicules VALUES
("48213-A-6", "Dacia", "Logan", 2021, "diesel", "blanc", 25000, 45200),
("51877-B-6", "Renault", "Clio 5", 2022, "essence", "gris", 30000, 31800),
("60342-A-6", "Peugeot", "208", 2023, "essence", "rouge", 35000, 18900),
("37129-D-6", "Hyundai", "Accent", 2020, "diesel", "noir", 28000, 78400),
("55901-B-6", "Dacia", "Duster", 2022, "diesel", "bleu", 45000, 40150),
("62458-A-6", "Toyota", "Corolla Hybride", 2024, "hybride", "blanc", 60000, 9600);


INSERT INTO reservation
(id_client, immatriculation, date_debut, date_fin, prix_par_jour, caution, statut, date_creation)
VALUES
((SELECT id_client FROM clients WHERE telephone = "0612345601"), "48213-A-6", "2026-09-05", "2026-09-08", 25000, 200000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0656789005"), "62458-A-6", "2026-09-10", "2026-09-20", 60000, 500000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0623456702"), "51877-B-6", "2026-09-12", "2026-09-14", 30000, 150000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0678901207"), "55901-B-6", "2026-09-18", "2026-09-25", 45000, 300000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0634567803"), "37129-D-6", "2026-09-28", "2026-10-01", 28000, 0, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0690123409"), "60342-A-6", "2026-10-02", "2026-10-12", 35000, 250000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0612345601"), "51877-B-6", "2026-10-10", "2026-10-12", 30000, 150000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0645678904"), "48213-A-6", "2026-10-15", "2026-10-18", 25000, 200000, "annulee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0678901207"), "62458-A-6", "2026-10-20", "2026-10-23", 60000, 400000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0667890106"), "55901-B-6", "2026-10-28", "2026-11-02", 45000, 300000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0689012308"), "60342-A-6", "2026-11-05", "2026-11-07", 35000, 200000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0623456702"), "37129-D-6", "2026-11-10", "2026-11-15", 28000, 150000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0678901207"), "48213-A-6", "2026-11-14", "2026-11-16", 25000, 200000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0612345601"), "62458-A-6", "2026-11-20", "2026-11-24", 60000, 400000, "terminee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0656789005"), "55901-B-6", "2026-12-01", "2026-12-05", 45000, 300000, "annulee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0634567803"), "60342-A-6", "2026-12-10", "2026-12-18", 35000, 200000, "en_cours", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0645678904"), "48213-A-6", "2026-12-12", "2026-12-20", 25000, 200000, "en_cours", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0667890106"), "51877-B-6", "2026-12-19", "2026-12-22", 30000, 150000, "confirmee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0690123409"), "62458-A-6", "2026-12-23", "2027-01-03", 60000, 500000, "confirmee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0689012308"), "37129-D-6", "2026-12-26", "2026-12-28", 28000, 150000, "en_attente", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0678901207"), "55901-B-6", "2027-01-05", "2027-01-09", 45000, 300000, "en_attente", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0623456702"), "48213-A-6", "2027-01-15", "2027-01-17", 25000, 200000, "confirmee", NOW()),
((SELECT id_client FROM clients WHERE telephone = "0667890106"), "51877-B-6", "2026-12-15", "2026-12-17", 30000, 200000, "confirmee", NOW());


INSERT INTO entretien
(immatriculation, le_type, date_prevue, date_realisee, cout_centimes)
VALUES
("48213-A-6", "vidange", "2026-09-20", "2026-09-20", 45000),
("37129-D-6", "pneus", "2026-10-05", "2026-10-06", 180000),
("62458-A-6", "revision", "2026-10-28", "2026-10-29", 120000),
("55901-B-6", "freins", "2026-11-05", "2026-11-05", 65000),
("51877-B-6", "vidange", "2026-11-18", "2026-11-18", 40000),
("60342-A-6", "controle technique", "2026-12-28", NULL, 30000),
("37129-D-6", "courroie distribution", "2027-01-08", NULL, 250000),
("48213-A-6", "vidange", "2027-01-02", NULL, 45000),
("62458-A-6", "revision", "2027-03-15", NULL, 120000),
("55901-B-6", "assurance", "2027-01-01", NULL, 0);


INSERT INTO paiement
(id_reservation, date_paiement, montant, mode)
VALUES
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "612345601") AND immatriculation = "48213-A-6" AND date_debut = "2026-09-05"), "2026-09-08", 75000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "656789005") AND immatriculation = "62458-A-6" AND date_debut = "2026-09-10"), "2026-09-10", 300000, "carte"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "656789005") AND immatriculation = "62458-A-6" AND date_debut = "2026-09-10"), "2026-09-20", 300000, "carte"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "623456702") AND immatriculation = "51877-B-6" AND date_debut = "2026-09-12"), "2026-09-14", 60000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "678901207") AND immatriculation = "55901-B-6" AND date_debut = "2026-09-18"), "2026-09-25", 315000, "virement"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "634567803") AND immatriculation = "37129-D-6" AND date_debut = "2026-09-28"), "2026-10-01", 84000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "690123409") AND immatriculation = "60342-A-6" AND date_debut = "2026-10-02"), "2026-10-12", 350000, "carte"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "612345601") AND immatriculation = "51877-B-6" AND date_debut = "2026-10-10"), "2026-10-12", 60000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "678901207") AND immatriculation = "62458-A-6" AND date_debut = "2026-10-20"), "2026-10-23", 180000, "carte"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "667890106") AND immatriculation = "55901-B-6" AND date_debut = "2026-10-28"), "2026-11-02", 225000, "virement"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "689012308") AND immatriculation = "60342-A-6" AND date_debut = "2026-11-05"), "2026-11-07", 70000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "623456702") AND immatriculation = "37129-D-6" AND date_debut = "2026-11-10"), "2026-11-15", 100000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "678901207") AND immatriculation = "48213-A-6" AND date_debut = "2026-11-14"), "2026-11-16", 50000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "612345601") AND immatriculation = "62458-A-6" AND date_debut = "2026-11-20"), "2026-11-24", 240000, "carte"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "634567803") AND immatriculation = "60342-A-6" AND date_debut = "2026-12-10"), "2026-12-10", 140000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "645678904") AND immatriculation = "48213-A-6" AND date_debut = "2026-12-12"), "2026-12-12", 100000, "especes"),
((SELECT id_reservation FROM reservation WHERE id_client = (SELECT id_client FROM clients WHERE telephone = "690123409") AND immatriculation = "62458-A-6" AND date_debut = "2026-12-23"), "2026-12-01", 200000, "virement");