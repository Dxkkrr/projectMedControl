<?php
// Reportar erros internos
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

// Importa a conexão (verifique se o nome é db.php ou bd.php)
require_once __DIR__ . '/../config/db.php';

$json = file_get_contents("php://input");
$data = json_decode($json, true);

if ($data) {
    // Sanitização para segurança
    $produto_nome = $conn->real_escape_string($data['produto_nome']);
    $qtd          = (int)$data['qtd'];
    $lote         = $conn->real_escape_string($data['lote']);
    $validade     = $conn->real_escape_string($data['validade']);
    $paciente     = $conn->real_escape_string($data['paciente_nome']);
    $cpf          = $conn->real_escape_string($data['cpf']);
    $data_mov     = $conn->real_escape_string($data['data_mov']);
    $cod          = $conn->real_escape_string($data['cod_atendimento']);
    $solicitacao  = $conn->real_escape_string($data['solicitacao']);

    // SQL com as colunas sincronizadas
    $sql = "INSERT INTO dispensacoes 
            (produto_nome, qtd, lote, validade, paciente_nome, cpf, data_mov, cod_atendimento, solicitacao) 
            VALUES 
            ('$produto_nome', $qtd, '$lote', '$validade', '$paciente', '$cpf', '$data_mov', '$cod', '$solicitacao')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "sucesso", "mensagem" => "Dispensação realizada com sucesso!"]);
    } else {
        echo json_encode(["status" => "erro", "message" => "Erro no banco: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "erro", "message" => "Nenhum dado recebido pelo servidor"]);
}
$conn->close();