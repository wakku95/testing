<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'school';
$port = 3307;


try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname",$user,$pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo 'connected';
} catch (PDOException $e) {
    echo "not connected. error :".$e.getMessage();
}
 
?>