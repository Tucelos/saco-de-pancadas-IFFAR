<?php
include_once("db_conect.php");
//session_start();

$usuarioId = $_SESSION['id_atleta'];

$consulta = "SELECT aceleracao, velocidade, forca, tempo, numGolpe FROM `golpe` WHERE id_atleta = $usuarioId order by numGolpe desc limit 10";
$aceleracaoes = [];
$velocidades = [];
$tempos = [];
$numGolpes = [];
$cont = 0;
$con = $pdo->query($consulta);
if ($con->rowCount() > 0) {
    $arrayDados = $con->fetchAll();
    /*foreach($arrayDados as list($a, $b, $c, $d)){
        echo "aceleração: $a velocidade: $b força: $c numGolpe: $d</br>";
        array_push($aceleracaoes, $a);
        array_push($numGolpes, $d);
    } */
    // Envie os dados como JSON
    $cont = 0;
    foreach($arrayDados as $dados){
        $aceleracaoes[] = $dados['aceleracao'];
        $tempos[] = $dados['tempo'];
        $numGolpes[] = $dados['numGolpe'];
    }  
    $tempos =  array_reverse($tempos);
    $numGolpes =  array_reverse($numGolpes);
    $aceleracaoes =  array_reverse($aceleracaoes);
}

else{
    echo "Erro ao consultar dados no banco"; 
}

//echo json_encode($arrayDados);

?>