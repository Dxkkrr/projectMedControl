<?php

$request = $_GET['url'] ?? '';

switch ($request) {
    case 'usuarios':
        require 'routes/usuarios.php';
        break;

    case 'login':
        require 'routes/login.php';
        break;

    default:
        echo json_encode(["erro" => "Rota Não Encontrada"]);
        break;
}

?>