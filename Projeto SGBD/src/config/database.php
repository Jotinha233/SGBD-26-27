<?php

$host = "db";
$user = "root";
$password = "root";
$database = "sgbd";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Erro na ligação à base de dados: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
