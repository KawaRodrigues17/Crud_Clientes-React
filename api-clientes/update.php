<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

include("conexao.php");

$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

$sql = "UPDATE clientes
SET nome='$nome',
email='$email',
telefone='$telefone'
WHERE id='$id'";

if($conn->query($sql)){
    echo "Cliente atualizado";
}else{
    echo "Erro";
}

?>