<?php
session_start();
include_once("db_conect.php");
include_once("dadosUsuarios.php");

//$consulta = "SELECT acel_x, acel_y, acel_z, id from golpe, atleta where $id = id_atleta;";
/* SELECT * from golpe, atleta WHERE id = 3 AND id_atleta = 3 ORDER BY dia DESC, hora DESC LIMIT 1; */
$consulta = "SELECT * from golpe, atleta where id =$id and id_atleta =$id ORDER BY dia DESC, hora DESC LIMIT 1";

// verifica se a consulta retornou algum valor.
$stmt = $pdo->query($consulta);
if($stmt->rowCount() > 0){
    // verifica o número de linhas retornadas
    $resultado = $stmt->fetch();
    $aceleracao = $resultado['aceleracao'];
    $velocidade = $resultado['velocidade'];
    $forca = $resultado['forca'];
    $tempo = $resultado['tempo'];
    if($aceleracao === null){
        $aceleracao = 0.0;
        $velocidade = 0.0;
        $forca = 0.0;
    }
    else{
        $aceleracao = round($resultado['aceleracao'], 2, PHP_ROUND_HALF_UP);        
        $velocidade = round($resultado['velocidade'], 2 ,PHP_ROUND_HALF_UP);
        $forca = round($resultado['forca'], 2, PHP_ROUND_HALF_UP);  
        $tempo = round($resultado['tempo'], 2, PHP_ROUND_HALF_UP);  

        include_once("atualizaMaiorGolpe.php");  // carrega os maiores golpes      
        include_once("arrayDados.php"); // carrega array de dados para gráficos de linha
        
        /* foreach($aceleracaoes as $key => $value){
            echo $key." ->".$value;
            echo "</br>";
        }*/

        $data = array(
        'aceleracao' => $aceleracao,
        'velocidade' => $velocidade,
        'forca' => $forca,
        'tempo' => $tempo,
        'acelMax' => $maxAcel,
        'velMax' => $maxVel,
        'forcaMax' => $maxForca,
        'tempoMin' => $minTempo,
        'aceleracaoes' => $aceleracaoes,
        'tempos' => $tempos,
        'numGolpes' => $numGolpes
        );
        
        echo json_encode($data);

    }
    // Consulta a quantidade de linhas da tabela golpe que o atleta executou
    $consulta = "SELECT COUNT(*) FROM golpe, atleta WHERE id_atleta = $id and id = $id";
    $stmt = $pdo->query($consulta);
    $resultado = $stmt->fetch();
    $golpe = $resultado[0]; // valor máximo de golpes 
    // atualiza a coluna da tabela golpe
    $consulta = "UPDATE golpe set numGolpe = $golpe where id_atleta = $id ORDER BY dia DESC, hora DESC LIMIT 1";
    $stmt = $pdo->query($consulta);
    
}
else{
    //echo "A consulta não encontrou resultados";
    $aceleracao = 0.0; 
    $forca = 0.0;
    $velocidade = 0.0;
}

// para calcular o módulo de uma vetor a partir de seus escalares.
/*$aceleracao = sqrt((pow($acel_x, 2) + pow($acel_y, 2) + pow($acel_z, 2)));
$aceleracao = round($aceleracao, 2, PHP_ROUND_HALF_UP)*/


?>