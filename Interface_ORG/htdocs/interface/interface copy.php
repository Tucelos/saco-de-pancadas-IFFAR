<?php
session_start();
include("config/verifica.php");
include("config/dadosGolpes.php");
include("config/AtualizaMaiorGolpe.php");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/interface.css">
    <script src="./js/jquey.js"></script>
    
    <title>Interface de dados</title>
    <!--<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play&display=swap" rel="stylesheet">-->
</head>
<body>
    <div class="container">
        <span>
            <div class="container_dados">
                <span id="dados">
                <h2>Golpe: <?php echo $golpe?></h2>
                    <table>
                        <tr>
                        <td>aceleração:</td>
                        <td><?php echo $aceleracao ?></td>
                        <td>m/s²</td>
                        </tr>  
                        <tr>
                            <td>velocidade:</td> 
                            <td><?php echo $velocidade ?></td>
                            <td>m/s</td>
                        </tr>  
                        <tr>
                            <td>força:</td>
                            <td><?php echo $forca ?></td>
                            <td>N</td>
                        </tr>                    
                    </table>
                </span>
                <span>
                <h2>Melhor Golpe: </h2>
                    <table>
                        <tr>
                            <td>aceleração:</td>
                            <td><?php echo $maxAcel?></td>
                            <td>m/s²</td>
                        </tr>  
                        <tr>
                            <td>velocidade:</td> 
                            <td><?php echo $maxVel?></td>
                            <td>m/s</td>
                        </tr>  
                        <tr>
                            <td>força:</td>
                            <td>00.00</td>
                            <td>N/m</td>
                        </tr>
                    
                    </table>
                </span>                       
            </div>
            <div class="container_graficos">
                <h2>container gráfico</h2>
            </div>
        </span>
        <div class="container_usuario">
            <img src="img/account-circle-line_200px.jpg" alt="imagem do usuário">
            <p>Nome: <?php echo $nome?></p>
            <p>Id usuario: <?php echo $id?></p>
            <p>Faixa: <?php echo $faixa?></p>            
            <a href="config/logOut.php"><button>sair</button></a>
        </div>    
    </div>



</body>
</html>