<?php   
include_once("db_conect.php");

$usuario = $_SESSION['usuario'];
// dados do usuário a serem populados.

//;
$consulta = "select nome, faixa, id from atleta, login where usuario = '$usuario' and id = id_atleta";

$resultado = $pdo->query($consulta);
$linha = $resultado->fetch();

$nome = $linha['nome'];
$faixa = $linha['faixa'];
$id = $linha['id'];
/*
echo $nome;
echo $faixa;
echo $id;
*/
?>