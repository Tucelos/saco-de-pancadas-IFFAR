<?php
include_once("db_conect.php");
$id_atleta = $_SESSION['id_atleta'];

$atualiza = "SELECT MAX(aceleracao) as maxAcel, MAX(velocidade) as maxVel, MAX(forca) as maxForca, MIN(tempo) as minTempo FROM golpe WHERE id_atleta = $id_atleta";

$con = $pdo->query($atualiza);

if($con->rowCount() > 0){
    $resultado = $con->fetch();
    $maxAcel = ROUND($resultado['maxAcel'], 2);
    $maxVel = ROUND($resultado['maxVel'], 2);
    $maxForca = ROUND($resultado['maxForca'], 2);
    $minTempo = ROUND($resultado['minTempo'], 0);

    $atualiza = "UPDATE golpe
    SET acel_max = (SELECT MAX(aceleracao) FROM golpe WHERE id_atleta = $id_atleta),
        velo_max = (SELECT MAX(velocidade) FROM golpe WHERE id_atleta = $id_atleta),
        forca_max = (SELECT MAX(forca) FROM golpe WHERE id_atleta = $id_atleta)
        
    WHERE id_atleta = $id_atleta
    ORDER BY dia DESC, hora DESC LIMIT 1";

    $con = $pdo->query($atualiza);
}

?>