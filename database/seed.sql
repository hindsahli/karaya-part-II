USE kari ;

INSERT INTO clients VALUES
("C01", "El Amrani", "Karim", "612345601", "karim.elamrani@exemple.ma", "Nador", "2015-06-12" ),
("C02", "Benali", "Sara", "623456702", "sara.benali@exemple.ma", "Nador", "2019-03-04"),
("C03", "Ouazzani", "Mehdi", "634567803", "mehdi.ouazzani@exemple.ma", "Selouane", "2012-11-20" ),
("C04", "Haddou", "Nadia", "645678904", "nadia.haddou@exemple.ma", "Nador", "2020-09-15"),
("C05", "Martin", "Julien", "656789005", "julien.martin@exemple.fr", "Lyon", "2010-01-08"),
("C06", "Ait Brahim", "Youssra", "667890106", "youssra.aitbrahim@exemple.ma", "Zaio", "2018-07-30"),
("C07", "Tahiri", "Omar", "678901207", "omar.tahiri@exemple.ma", "Nador", "2016-05-22"),
("C08", "Rahmouni", "Imane", "689012308", "imane.rahmouni@exemple.ma", "Al Hoceima", "2021-02-11"),
("C09", "Garcia", "Lucia", "690123409", "lucia.garcia@exemple.es", "Malaga", "2014-10-03"),
("C10", "Bouzid", "Anas", "601234510", "anas.bouzid@exemple.ma", "Nador", "2022-12-01");


INSERT INTO vehicules VALUES
("48213-A-6", "Dacia", "Logan", 2021, "diesel", "blanc", 25000, 45200),
("51877-B-6", "Renault", "Clio 5", 2022, "essence", "gris", 30000, 31800),
("60342-A-6", "Peugeot", "208", 2023, "essence", "rouge", 35000, 18900),
("37129-D-6", "Hyundai", "Accent", 2020, "diesel", "noir", 28000, 78400),
("55901-B-6", "Dacia", "Duster", 2022, "diesel", "bleu", 45000, 40150),
("62458-A-6", "Toyota", "Corolla Hybride", 2024, "hybride", "blanc", 60000, 9600);


INSERT INTO reservation VALUES
("R001", (SELECT id_client FROM clients WHERE telephone = "612345601"), "48213-A-6", "2026-09-05", "2026-09-08", 25000, 200000, "terminee", NOW()),
("R002", (SELECT id_client FROM clients WHERE telephone = "656789005"), "62458-A-6", "2026-09-10", "2026-09-20", 60000, 500000, "terminee", NOW()),
("R003", (SELECT id_client FROM clients WHERE telephone = "623456702"), "51877-B-6", "2026-09-12", "2026-09-14", 30000, 150000, "terminee", NOW()),
("R004", (SELECT id_client FROM clients WHERE telephone = "678901207"), "55901-B-6", "2026-09-18", "2026-09-25", 45000, 300000, "terminee", NOW()),
("R005", (SELECT id_client FROM clients WHERE telephone = "634567803"), "37129-D-6", "2026-09-28", "2026-10-01", 28000, 0, "terminee", NOW()),
("R006", (SELECT id_client FROM clients WHERE telephone = "690123409"), "60342-A-6", "2026-10-02", "2026-10-12", 35000, 250000, "terminee", NOW()),
("R007", (SELECT id_client FROM clients WHERE telephone = "612345601"), "51877-B-6", "2026-10-10", "2026-10-12", 30000, 150000, "terminee", NOW()),
("R008", (SELECT id_client FROM clients WHERE telephone = "645678904"), "48213-A-6", "2026-10-15", "2026-10-18", 25000, 200000, "annulee", NOW()),
("R009", (SELECT id_client FROM clients WHERE telephone = "678901207"), "62458-A-6", "2026-10-20", "2026-10-23", 60000, 400000, "terminee", NOW()),
("R010", (SELECT id_client FROM clients WHERE telephone = "667890106"), "55901-B-6", "2026-10-28", "2026-11-02", 45000, 300000, "terminee", NOW()),
("R011", (SELECT id_client FROM clients WHERE telephone = "689012308"), "60342-A-6", "2026-11-05", "2026-11-07", 35000, 200000, "terminee", NOW()),
("R012", (SELECT id_client FROM clients WHERE telephone = "623456702"), "37129-D-6", "2026-11-10", "2026-11-15", 28000, 150000, "terminee", NOW()),
("R013", (SELECT id_client FROM clients WHERE telephone = "678901207"), "48213-A-6", "2026-11-14", "2026-11-16", 25000, 200000, "terminee", NOW()),
("R014", (SELECT id_client FROM clients WHERE telephone = "612345601"), "62458-A-6", "2026-11-20", "2026-11-24", 60000, 400000, "terminee", NOW()),
("R015", (SELECT id_client FROM clients WHERE telephone = "656789005"), "55901-B-6", "2026-12-01", "2026-12-05", 45000, 300000, "annulee", NOW()),
("R016", (SELECT id_client FROM clients WHERE telephone = "634567803"), "60342-A-6", "2026-12-10", "2026-12-18", 35000, 200000, "en_cours", NOW()),
("R017", (SELECT id_client FROM clients WHERE telephone = "645678904"), "48213-A-6", "2026-12-12", "2026-12-20", 25000, 200000, "en_cours", NOW()),
("R018", (SELECT id_client FROM clients WHERE telephone = "667890106"), "51877-B-6", "2026-12-19", "2026-12-22", 30000, 150000, "confirmee", NOW()),
("R019", (SELECT id_client FROM clients WHERE telephone = "690123409"), "62458-A-6", "2026-12-23", "2027-01-03", 60000, 500000, "confirmee", NOW()),
("R020", (SELECT id_client FROM clients WHERE telephone = "689012308"), "37129-D-6", "2026-12-26", "2026-12-28", 28000, 150000, "en_attente", NOW()),
("R021", (SELECT id_client FROM clients WHERE telephone = "678901207"), "55901-B-6", "2027-01-05", "2027-01-09", 45000, 300000, "en_attente", NOW()),
("R022", (SELECT id_client FROM clients WHERE telephone = "623456702"), "48213-A-6", "2027-01-15", "2027-01-17", 25000, 200000, "confirmee", NOW()),
("R024", (SELECT id_client FROM clients WHERE telephone = "667890106"), "51877-B-6", "2026-12-15", "2026-12-17", 30000, 200000, "confirmee", NOW());

INSERT INTO entretien VALUES
("E01", "48213-A-6", "vidange", "2026-09-20", "2026-09-20", 45000),
("E02", "37129-D-6", "pneus", "2026-10-05", "2026-10-06", 180000),
("E03", "62458-A-6", "revision", "2026-10-28", "2026-10-29", 120000),
("E04", "55901-B-6", "freins", "2026-11-05", "2026-11-05", 65000),
("E05", "51877-B-6", "vidange", "2026-11-18", "2026-11-18", 40000),
("E06", "60342-A-6", "controle technique", "2026-12-28", NULL, 30000),
("E07", "37129-D-6", "courroie distribution", "2027-01-08", NULL, 250000),
("E08", "48213-A-6", "vidange", "2027-01-02", NULL, 45000),
("E09", "62458-A-6", "revision", "2027-03-15", NULL, 120000),
("E10", "55901-B-6", "assurance", "2027-01-01", NULL, 0);

INSERT INTO paiement VALUES
("P001", "R001", "2026-09-08", 75000, "especes"),
("P002", "R002", "2026-09-10", 300000, "carte"),
("P003", "R002", "2026-09-20", 300000, "carte"),
("P004", "R003", "2026-09-14", 60000, "especes"),
("P005", "R004", "2026-09-25", 315000, "virement"),
("P006", "R005", "2026-10-01", 84000, "especes"),
("P007", "R006", "2026-10-12", 350000, "carte"),
("P008", "R007", "2026-10-12", 60000, "especes"),
("P009", "R009", "2026-10-23", 180000, "carte"),
("P010", "R010", "2026-11-02", 225000, "virement"),
("P011", "R011", "2026-11-07", 70000, "especes"),
("P012", "R012", "2026-11-15", 100000, "especes"),
("P013", "R013", "2026-11-16", 50000, "especes"),
("P014", "R014", "2026-11-24", 240000, "carte"),
("P015", "R016", "2026-12-10", 140000, "especes"),
("P016", "R017", "2026-12-12", 100000, "especes"),
("P017", "R019", "2026-12-01", 200000, "virement");

