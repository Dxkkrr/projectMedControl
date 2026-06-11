<?php
//header("Access-Control-Allow-Origin: *");
//header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
//header("Access-Control-Allow-Headers: Content-Type");

//if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
 //   http_response_code(200);
 //  exit();
//}

//header("Content-Type: application/json");

//include(__DIR__ . "/../config/db.php");

//$data = json_decode(file_get_contents("php://input"), true);

//if (!isset($data['nome']) || !isset($data['coren'])) {
//    echo json_encode([
 //       "erro" => "Dados incompletos"
 //   ]);
//    exit();
//}

//$nome = $data['nome'];
//$coren = $data['coren'];

//if (empty($nome) || empty($coren)) {
   // echo json_encode([
 //       "erro" => "Campos vazios"
   // ]);
   // exit();
//}

//$stmt = $conn->prepare("SELECT * FROM usuarios WHERE nome = ? AND coren = ?");
//if (!$stmt) {
//    echo json_encode([
 //       "erro" => "Erro na preparação da consulta"
 //   ]);
//    exit();
//}

//$stmt->bind_param("ss", $nome, $coren);

//if (!$stmt->execute()) {
 //   echo json_encode([
   //     "erro" => "Erro ao executar consulta"
   // ]);
 //   exit();
//}

//$result = $stmt->get_result();

//if ($result->num_rows > 0) {

   //$user = $result->fetch_assoc();

    //echo json_encode([
        //"status" => "login",
        //"nome" => $user['nome'],
        //"coren" => $user['coren']
    //]);

//} else {

    //$stmt = $conn->prepare("INSERT INTO usuarios (nome, coren) VALUES (?, ?)");
    
    //if (!$stmt) {
        //echo json_encode([
         //   "erro" => "Erro na preparação do cadastro"
       // ]);
       // exit();
    //}

    //$stmt->bind_param("ss", $nome, $coren);

    //if (!$stmt->execute()) {
    //    echo json_encode([
     //       "erro" => "Erro ao cadastrar usuário"
      //  ]);
      //  exit();
    //}

    // salvar em JSON
    //$file = __DIR__ . "/../data/usuarios.json";

    //if (!file_exists($file)) {
      //  file_put_contents($file, json_encode([]));
   //}

    //$usuarios = json_decode(file_get_contents($file), true);

   // $usuarios[] = [
       // "nome" => $nome,
        //"coren" => $coren
    //];

 //   file_put_contents($file, json_encode($usuarios, JSON_PRETTY_PRINT));

 //   echo json_encode([
  //      "status" => "cadastrado",
    //    "nome" => $nome,
    //    "coren" => $coren
    //]);
//}