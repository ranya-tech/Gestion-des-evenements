<?php
$host = 'localhost';
$dbname = 'gestion_reservations';
$username = 'root';
$password = '';
try{
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username,$password);
    $pdo->setAttribute(PDO:: ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);
}catch(PDOException $a){
    echo "Erreurs: ". $a->getMessage();
}
?>