USE kari;

-- 1) Véhicules disponibles aujourd'hui
SELECT * FROM vehicules v 
where NOT EXISTS (
    SELECT * from reservation r
    where  r.immatriculation = v.immatriculation
    and statut != 'annulee'
    and date_debut <= curdate()
    and date_fin > curdate()
);

-- 2) Réservations d'un client avec modèle et immatriculation
SELECT * from clients c
join reservation r  
on r.id_client = c.id_client 
join vehicules v
ON r.immatriculation = v.immatriculation
Where  c.id_client = 'C01' ;

-- 3) Chiffre d'affaires par mois
select SUM(prix_par_jour)
from reservation
where month(date_fin) = month(curdate())
AND YEAR(date_fin) = YEAR(CURDATE()); 

-- 4) Clients sans réservation avec LEFT JOIN
select * from clients c
LEFT join reservation r
on  r.id_client = v.id_client   
where r.id_client is NULL ;


-- 5) Véhicules dont le prix_jour dépasse la moyenne
SELECT * FROM vehicules
WHERE prix_jour > (
    SELECT AVG(prix_jour)
    FROM vehicules
);

-- 6) Nombre de réservations par statut
 select count(statut)
 from reservation 
 group by statut;

-- 7) Clients ayant plus de 2 réservations
select id_client , count(id_client)
 from reservation 
 group by id_client
 having count(id_client) > 2 ;

-- 8) Montant total des paiements par marque de véhicule
SELECT marque , sum(montant)
FROM vehicules v
JOIN reservation r
ON v.immatriculation = r.immatriculation
JOIN paiement p
ON r.id_reservation = p.id_reservation
group by marque ;