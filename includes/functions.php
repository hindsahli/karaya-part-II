<?php

$phoneRegex = '/^06[0-9]{8}$/' ;
$immatriculationRegex = '/^[0-9]{5}-[A-Z]-[0-9]$/' ;
 
function validateName($name){
    if(strlen($name) < 2 || strlen($name) > 40 )
       {
        return "le nom est invalid";
       } 
       return null ;
}

function priceDay($price)
{
    if (filter_var($price, FILTER_VALIDATE_INT, [
        "options" => [
            "min_range" => 20000,
            "max_range" => 80000
        ]
    ]) === false) {
        return "le prix est invalid";
    }

    return null;
}

function validatePhone($number){
    global $phoneRegex;
    if(!preg_match($phoneRegex , $number))
        {
            return "le numero d telephone nest pas valid";
        }
    return null ;
}
function validateImmatriculation($immatriculation){
    global $immatriculationRegex ;
    if(!preg_match($immatriculationRegex , $immatriculation))
        {
            return "le numero d immatriculation nest pas valid";
        }
    return null ;
}

function validateEmail($email){
    if(!empty($email) && !filter_var($email , FILTER_VALIDATE_EMAIL)){
        return "email est invalid";
    }
    return null;
}
function validateCaution($caution){
    if (filter_var($caution, FILTER_VALIDATE_INT, [
        "options" => [
            "min_range" => 0,
            "max_range" => 500000
        ]
    ]) === false) {
        return "La caution est invalide.";
    }
    return null;
}
function validateReservationDates($date_debut, $date_fin){
    if(strtotime($date_fin) <= strtotime($date_debut)){
        return "La date de fin doit être après la date de début.";
    }
    return null;
}