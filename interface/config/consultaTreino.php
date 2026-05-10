<?php
session_start();

include_once("db_conect.php");

$id_atleta = $_SESSION['id_atleta'];
$filtro = $_POST['filter_type'];
$ordem = $_POST['order'];
$intervalo;
// definindo o intervalo com base no filtro
switch ($filtro) {
    case 'dia':
        $intervalo = "dia = CURDATE()";
        break;
    case 'semana':
        $intervalo = "dia = CURDATE() - INTERVAL 1 WEEK";
        break;
    case 'mês':
        $intervalo = "dia = CURDATE() - INTERVAL 1 MONTH"; 
        break;
}
 
// definindo a ordem de filtragem

$ordemDoFiltro = ($ordem == 'crescente') ? 'ASC' : 'DESC';

$sql = "SELECT * FROM golpe WHERE id_atleta = $id_atleta ORDER BY $intervalo $ordemDoFiltro";
echo $sql;
$result = $pdo->query($sql);

if($result->rowCount() > 0){
    echo "<ul>";
    while($row = $result->fetch(PDO::FETCH_ASSOC)){
        echo "<li>";
        echo "Aceleração: ".$row['aceleracao']."<br>";
        echo "</li>";
    }
    echo "</ul>";
}
else{
    echo "Nenhum resultado encontrado.";
}

?>