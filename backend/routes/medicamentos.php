<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

require_once __DIR__ . '/../config/db.php';

$json = file_get_contents("php://input");
$data = json_decode($json, true);

if ($data) {
    $id = isset($data['id']) ? (int)$data['id'] : null;
    $acao = isset($data['acao']) ? $data['acao'] : '';

    if ($acao === 'excluir' && $id) {
        $sql = "DELETE FROM medicamentos WHERE id = $id";
    } 
    else {
        // Dados comuns para INSERT e UPDATE
        $nome = $conn->real_escape_string($data['nome']);
        $qtd = (int)$data['quantidade'];
        $tipo = $conn->real_escape_string($data['tipo']);
        $cod = $conn->real_escape_string($data['codigo']);
        $lote = $conn->real_escape_string($data['lote']);
        $recebido = $conn->real_escape_string($data['dataRecebido']);
        $validade = $conn->real_escape_string($data['validade']);

        if ($id) {
            $sql = "UPDATE medicamentos SET 
                    nome='$nome', quantidade=$qtd, tipo='$tipo', 
                    codigo='$cod', lote='$lote', data_recebimento='$recebido', 
                    data_vencimento='$validade' 
                    WHERE id = $id";
        } else {
            $sql = "INSERT INTO medicamentos (nome, quantidade, tipo, codigo, lote, data_recebimento, data_vencimento) 
                    VALUES ('$nome', $qtd, '$tipo', '$cod', '$lote', '$recebido', '$validade')";
        }
    }

    if ($conn->query($sql)) {
        echo json_encode([
            "status" => "sucesso", 
            "id" => $id ?? $conn->insert_id,
            "mensagem" => "Operação realizada com sucesso"
        ]);
    } else {
        echo json_encode(["status" => "erro", "message" => $conn->error]);
    }
}
$conn->close();
?>