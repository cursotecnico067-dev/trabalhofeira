<?php
$conn = new mysqli("localhost", "root", "", "chamada");

// verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>