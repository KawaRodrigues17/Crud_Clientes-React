<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

include("conexao.php");

$id = $_POST['id'];

$sql = "DELETE FROM clientes WHERE id='$id'";

if($conn->query($sql)){
    echo "Cliente excluído";
}else{
    echo "Erro";
}
?>