<?php
$servername = "localhost";
$username = "root"; // Padrão do XAMPP
$password = ""; // Padrão do XAMPP
$dbname = "gado_db";

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>