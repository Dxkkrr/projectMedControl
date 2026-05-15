<?php
// Exibir erros para ajudar no debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Headers de Permissão (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Responde ao "pre-check" do navegador
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

// Importa a conexão seguindo seu exemplo
require_once __DIR__ . '/../config/db.php';

// Recebe os dados do Vue
$json = file_get_contents("php://input");
$data = json_decode($json, true);

if ($data) {
    // Sanitização dos dados seguindo seu padrão real_escape_string
    $nome     = $conn->real_escape_string($data['nome']);
    $qtd      = (int)$data['qtd'];
    $lote     = $conn->real_escape_string($data['lote']);
    $validade = $conn->real_escape_string($data['validade']);
    $motivo   = $conn->real_escape_string($data['motivo']);

    // Monta a SQL de inserção
    $sql = "INSERT INTO produtos_danificados (nome, qtd, lote, validade, motivo) 
            VALUES ('$nome', $qtd, '$lote', '$validade', '$motivo')";

    if ($conn->query($sql)) {
        echo json_encode([
            "status" => "sucesso", 
            "mensagem" => "Produto danificado registrado com sucesso"
        ]);
    } else {
        echo json_encode([
            "status" => "erro", 
            "message" => "Erro no banco: " . $conn->error
        ]);
    }
} else {
    echo json_encode(["status" => "erro", "message" => "Nenhum dado recebido"]);
}

$conn->close();
?>