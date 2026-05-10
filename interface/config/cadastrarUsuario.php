<?php
include_once("db_conect.php");

$nome = $_POST['nome'].' '.$_POST['sobrenome'];
$faixa = $_POST['lista'];
$genero = $_POST['genero'];
$peso = $_POST['peso'];
$idade = $_POST['idade'];
    
$sql = "insert into atleta(nome, faixa, genero, peso, idade) values('$nome', '$faixa', '$genero','$peso','$idade')";

if($pdo->exec($sql) > 0){

    $atleta_id = $pdo->lastInsertId();
    echo "Id: ".$atleta_id."<br>";
    $login = $_POST['login'];
    $senha = md5($_POST["senha"]);
    echo $login."<br>";
    echo $senha;
    $sql = "insert into login(id_atleta, usuario, senha) values('$atleta_id', '$login', '$senha')";
    if($pdo->exec($sql) > 0){
        echo "Usuário cadastrado na tabela de login";
    }
    else{
        echo "Erro ao cadastrar login!";
    }
}
else{
    echo "erro ao inserir os dados no banco!";   
}

header('location:../index.php');
?>