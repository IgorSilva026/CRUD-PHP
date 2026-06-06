<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "bancodeteste";
$porta = 3307;

$conn = new mysqli($host, $usuario, $senha, $banco, $porta);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}