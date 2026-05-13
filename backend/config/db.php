<?php
$host = "localhost";
$user = "root";
$password = ""; 
$dbname = "medcontrol"; 

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    die(json_encode(["status" => "erro", "message" => "Falha na conexão: " . $conn->connect_error]));
}
?>