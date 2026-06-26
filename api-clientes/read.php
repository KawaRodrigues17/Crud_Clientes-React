<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

include("conexao.php");

$sql = "SELECT * FROM clientes";

$result = $conn->query($sql);

$dados = array();

while($row = $result->fetch_assoc()){
    $dados[] = $row;
}

echo json_encode($dados);

?>