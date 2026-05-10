<?php
session_start();
include_once("db_conect.php");
include_once("dadosUsuarios.php");
include_once("atualizaMaiorGolpe.php");
include_once("atualizaMedias.php");
include_once("arrayDados.php");
header('Content-Type: application/json');

$consulta = "SELECT * from golpe, atleta where id =$id and id_atleta =$id ORDER BY dia DESC, hora DESC LIMIT 1";

$aceleracao;
$velocidade;
$forca;
$tempo;
//dados dos gráficos de linha
$graficoAcel = $aceleracaoes;
$graficoTempo = $tempos;
$graficoNumGolpe = $numGolpes;

// verifica se a consulta retornou algum valor.
$stmt = $pdo->query($consulta);
if($stmt->rowCount() > 0){
    // verifica o número de linhas retornadas
    $resultado = $stmt->fetch();
    $aceleracao = ROUND($resultado['aceleracao'], 2);
    $velocidade = ROUND($resultado['velocidade'], 2);
    $forca = ROUND($resultado['forca'], 1);  
    $tempo = ROUND($resultado['tempo'], 0);  
    // Consulta a quantidade de linhas da tabela golpe que o atleta executou
    $consulta = "SELECT COUNT(*) FROM golpe, atleta WHERE id_atleta = $id and id = $id";
    $stmt = $pdo->query($consulta);
    $resultado = $stmt->fetch();
    $golpe = $resultado[0]; // valor máximo de golpes 
    // atualiza a coluna da tabela golpe
    $consulta = "UPDATE golpe set numGolpe = $golpe where id_atleta = $id ORDER BY dia DESC, hora DESC LIMIT 1";
    $stmt = $pdo->query($consulta);
    $dadosGolpe = array(
        'golpe' => $golpe,
        'aceleracao' => $aceleracao,
        'velocidade' => $velocidade,
        'forca' => $forca,
        'tempo' => $tempo,
        'acelMax' => $maxAcel,
        'velMax' => $maxVel,
        'forcaMax' => $maxForca,
        'tempoMin' => $minTempo,        
        'mediaAceleracao' => $mediaAceleracao,
        'mediaVelocidade' => $mediaVelocidade,
        'mediaForca' => $mediaForca,
        'mediaTempo' => $mediaTempo 
    );
    // tranforma dados em JSON
    
    echo json_encode($dadosGolpe);
    /*'acelMax' => $maxAcel,
        'velMax' => $maxVel */
}
else{
    //echo "A consulta não encontrou resultados";
    $dadosGolpe = array(
        'golpe' => '0',
        'aceleracao' => '0.0',
        'velocidade' => '0.0',
        'forca' => '0.0',
        'tempo' => '0.0',
        'acelMax' => '0.0',
        'velMax' => '0.0',
        'forcaMax' => '0.0',
        'tempoMin' => '0.0',        
        'mediaAceleracao' => '0.0',
        'mediaVelocidade' => '0.0',
        'mediaForca' => '0.0',
        'mediaTempo' => '0.0' 
    );

    echo json_encode($dadosGolpe);

}

// para calcular o módulo de uma vetor a partir de seus escalares.
/*$aceleracao = sqrt((pow($acel_x, 2) + pow($acel_y, 2) + pow($acel_z, 2)));
$aceleracao = round($aceleracao, 2, PHP_ROUND_HALF_UP)*/
?>