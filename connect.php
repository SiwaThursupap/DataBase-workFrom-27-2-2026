<?php
$servername = "localhost";
$username = "root";
$password = "" ;
$dbname = "register" ;

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname",$username,$password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch (PDOException $e) {
    echo "Connected falied: " . $e->getMessage();
}