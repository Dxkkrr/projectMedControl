<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Resposta para pre-flight do CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

require_once __DIR__ . '/../config/db.php';

$json = file_get_contents("php://input");
$data = json_decode($json, true);

if ($data) {
    $id = isset($data['id']) ? (int)$data['id'] : null;
    $acao = isset($data['acao']) ? $data['acao'] : '';

    // --- AÇÃO: EXCLUIR ---
    if ($acao === 'excluir' && $id) {
        $stmt = $conn->prepare("DELETE FROM vacinas WHERE id = ?");
        $stmt->bind_param("i", $id);
    } 
    // --- AÇÃO: EDITAR (UPDATE) ---
    else if ($id) {
        $stmt = $conn->prepare("UPDATE vacinas SET nome=?, quantidade=?, fabricante=?, codigo=?, lote=?, data_recebimento=?, data_vencimento=? WHERE id = ?");
        $stmt->bind_param("sisssssi", 
            $data['nome'], 
            $data['quantidade'], 
            $data['fabricante'], 
            $data['codigo'], 
            $data['lote'], 
            $data['dataRecebido'], 
            $data['validade'], 
            $id
        );
    } 
    // --- AÇÃO: CADASTRAR (INSERT) ---
    else {
        $stmt = $conn->prepare("INSERT INTO vacinas (nome, quantidade, fabricante, codigo, lote, data_recebimento, data_vencimento) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssss", 
            $data['nome'], 
            $data['quantidade'], 
            $data['fabricante'], 
            $data['codigo'], 
            $data['lote'], 
            $data['dataRecebido'], 
            $data['validade']
        );
    }

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "sucesso", 
            "id" => $id ?? $conn->insert_id,
            "mensagem" => "Operação realizada com sucesso"
        ]);
    } else {
        echo json_encode(["status" => "erro", "message" => $conn->error]);
    }
    $stmt->close();
}
$conn->close();
?>