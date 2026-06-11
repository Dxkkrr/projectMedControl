<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../config/db.php';

$sql = "SELECT * FROM medicamentos ORDER BY nome ASC";
$result = $conn->query($sql);

$medicamentos = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $medicamentos[] = [
            "id" => $row['id'],
            "nome" => $row['nome'],
            "quantidade" => $row['quantidade'],
            "tipo" => $row['tipo'],
            "codigo" => $row['codigo'],
            "lote" => $row['lote'],
            "dataRecebido" => $row['data_recebimento'],
            "validade" => $row['data_vencimento']
        ];
    }
}

echo json_encode($medicamentos);
$conn->close();
?>