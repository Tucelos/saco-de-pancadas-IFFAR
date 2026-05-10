<?php
session_start();

include_once("db_conect.php");

if(empty($_POST['usuario']) || empty($_POST['senha'])){
    header('location:../index.php');
    exit();
}

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];


$query = "select id_atleta, usuario from login where usuario = '$usuario' and senha = md5('{$senha}')";

$result = $pdo->query($query);
$row = $result->fetch();
$id_atleta = $row['id_atleta'];

if(empty($row)){
    echo "Usuário não encontrado :-(";
    header('location:../index.php');
}
else{
    $_SESSION['usuario'] = $usuario;
    $_SESSION['id_atleta'] = $id_atleta;
    header('location: ../interface.php');
    echo " - ".$id_atleta;
}


?>
