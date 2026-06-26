<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

include("conexao.php");

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

$sql = "INSERT INTO clientes(nome, email, telefone)
VALUES('$nome', '$email', '$telefone')";

if($conn->query($sql)){
    echo "Cliente cadastrado";
}else{
    echo "Erro";
}

?>