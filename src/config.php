<?php

// Conexiune la baza de date MySQL
$host = 'localhost';
$user = "root";
$pass = "";
$dbname = "apeluri112_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if($conn -> connect_error){
    die("Connection failed: " . $conn-> connect_error);
}

?>