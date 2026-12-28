<?php


function db(){
    $dsn = 'mysql:host=localhost;dbname=kari';
    $user = 'root';
    $passwd = "Mysql123";
    try{
        $connection = new PDO($dsn, $user, $passwd);
        $connection->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION); //PDO::ATTR_ERRMODE an attribute that controls the error-handling mode / ERRMODE_EXCEPTION tells PDO to throw an exception
        return $connection ;
    }
    catch(PDOException $e)
    {
        http_response_code(500); //Internal Server Error
        exit('Database connection failed. Please try again later.');
        //stops the execution of the PHP script after displaying the message.
    }
}
function redirect($page){
    header("Location: " . $page); //header of a php response , it tells the browser after excuting go back to that page and stop php script
    exit;
}
function e($value){
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ;
}