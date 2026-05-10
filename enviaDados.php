<?php
$conn = new mysqli('localhost', 'root', '', 'treino');

if ($conn->connect_error) {
    die("Conexão ao banco de dados falhou: " . $conn->connect_error);
}

// Consulta SQL retorna o valor da id de usuário logado
$sql = "SELECT id_atleta FROM login WHERE logado = 1 LIMIT 1"; // Limita a consulta a uma única linha
$result = $conn->query($sql);

// Verifica se há resultados
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id_atleta = $row['id_atleta'];  
    echo "id_atleta: ".$id_atleta."<br>";// método post é mais lento e aceleração não é dado sensível.
    //if(isset($_POST['acel_x']) && isset($_POST['acel_y']) && isset($_POST['acel_z'])){
    if(isset($_POST['aceleracao']) && isset($_POST['velocidade']) && isset($_POST['forca']) && isset($_POST['tempo'])){
        $aceleraca = (float)$_POST['aceleracao'];
        $velocidade = (float)$_POST['velocidade'];
        $forca = (float)$_POST['forca'];
        $tempo = (int)($_POST['tempo']);
        // conferindo os dados de aceleração.
        /*echo "aceleração em x: ".$acel_x."<br>";
        echo "aceleração em y: ".$acel_y."<br>";
        echo "aceleração em z: ".$acel_z."<br>";
        echo "id-atleta: ".$id_atleta;*/
        $sql = "insert into golpe(aceleracao, velocidade, forca, tempo, id_atleta) values(?, ?, ?, ?, ?)";
        $result = $conn->prepare($sql);
        $result->bind_param("dddii", $aceleraca, $velocidade, $forca, $tempo, $id_atleta);
        // conferindo se os da\dos foram enviados...
        if($result->execute()){
            echo "dados inseridos com sucesso";
        }
        else{
            echo "erro ao enviar os dados ao banco:( ".$result->error;
        }
    }
    else{
        echo "problema ao envio dos dados....";
    }

} else {
    echo "Nenhum resultado encontrado";
}

// Fecha a conexão com o banco de dados
$conn->close();
?>