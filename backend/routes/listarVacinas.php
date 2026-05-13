<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../config/db.php';

// Seleciona os campos, renomeando as datas para o padrão do seu frontend
$sql = "SELECT 
            id, 
            nome, 
            quantidade, 
            fabricante, 
            codigo, 
            lote, 
            data_recebimento as dataRecebido, 
            data_vencimento as validade 
        FROM vacinas 
        ORDER BY nome ASC";

$result = $conn->query($sql);

$vacinas = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $vacinas[] = $row;
    }
}

echo json_encode($vacinas);
$conn->close();
?>