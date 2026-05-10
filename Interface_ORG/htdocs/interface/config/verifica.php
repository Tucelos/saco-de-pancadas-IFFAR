<?php
//conecta com o banco
include_once("db_conect.php");

// salva a id do usuário na variável
$id_atleta = $_SESSION['id_atleta'];

// muda o campo logado na tabela do atleta para true.
$atualizaTabela = "update login set logado = true where id_atleta = '$id_atleta'";
/*
   necessita emplementar uma consulta no banco para saber se já tem um usuário logado na tabela login, desta forma, já existindo um usuário logado, este algoritmo é encerrado.
*/
if(!$_SESSION['usuario']){ // se não há usuário na sessão, volta para a tela de login
   
   header('location:../index.php');
   exit();

}
else{// se tem usuário na sessão então altera a coluna logado para true.

   $con = $pdo->query($atualizaTabela);

}
   
 
?>