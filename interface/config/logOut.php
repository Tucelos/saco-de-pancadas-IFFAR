<?php
include_once("db_conect.php");
session_start();

echo $_SESSION['usuario'];
$id_atleta = $_SESSION['id_atleta'];

echo $id_atleta;
$atualizaTabela = "update login set logado = false where id_atleta = '$id_atleta'";// muda o campo logado na tabela do atleta para false.
$con = $pdo->query($atualizaTabela);

//redireciona para a tela de login.
header("location:../index.php");
//Destroi a sessão eliminando os dados salvos
session_destroy();
exit();



?>