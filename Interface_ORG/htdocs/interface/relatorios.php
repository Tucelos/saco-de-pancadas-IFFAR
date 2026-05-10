<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatorio</title>
    <link rel="stylesheet" href="css/novoUsuario.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play&display=swap" rel="stylesheet">
    <script type="text/javascript" src="./js/jquery-3.7.1.min.js"></script>
</head>
<body>
    <span class="cabecalho">
        <h2>Relatório de treino</h2>
    </span>
    <span class="cabecalho">
        <h3>Filtrar</h2>
        <form>
            <select name="filtro" id="filtro" title="informa o filtro" required>
                <option value="dia">Dia</option>
                <option value="semana">Semana</option>
                <option value="mês">Mês</option>
            </select>
            <select name="ordem" id="ordem" title="ordem">
                <option value="crescente">Crescente</option>
                <option value="decrescente">Decrescente</option>
            </select>
            <button type="button" onclick="consultarDados()">consultar</button>
        </form>
        
    </span>
    <hr>
    <div id="resultado">

    </div>
    <hr>
    <span class="cabecalho">
        <button>Download</button>
    </span>
         
    <script>
        function consultarDados(){

            var filtro = document.getElementById("filtro").value;
            var ordem =document.getElementById("ordem").value;
            $.ajax({
                type: "POST",
                url: "config/consultaTreino.php", // Arquivo php que processa a consulta
                data: { filter_type: filtro, order: ordem},
                success:function(result){
                    // exibe o resultado na div resultado
                    console.log("recebendo dados");
                    $("#resultado").html(result);
                },
                error: function (status, error){
                    console.error("erro na requisição ajax: " + status + " - " + error);
                }
            });
        }
    </script>
</body>
</html>