<?php
include_once("db_conect.php");

$id_atleta = $_SESSION['id_atleta'];

$atualiza = "SELECT AVG(aceleracao) as mediaAceleracao, AVG(velocidade) as mediaVelocidade, AVG(forca) as mediaForca, AVG(tempo) as mediaTempo
FROM golpe WHERE id_atleta = $id_atleta";

$mediaAceleracao; 
$mediaVelocidade;
$mediaForca;
$mediaTempo;

$con = $pdo->query($atualiza);

if($con->rowCount() > 0){
    $resultado = $con->fetch();
    $mediaAceleracao = ROUND($resultado['mediaAceleracao'], 2);
    $mediaVelocidade = ROUND($resultado['mediaVelocidade'], 2);
    $mediaForca = ROUND($resultado['mediaForca'], 2);
    $mediaTempo = ROUND($resultado['mediaTempo'], 0);
/*echo " - ".$mediaAceleracao;
    echo " - ".$mediaVelocidade;
    echo " - ".$mediaForca;
    echo " - ".$mediaTempo; */
    
}
else{
    echo "erro ao acessar as informações com o banco de dados";
}

?>