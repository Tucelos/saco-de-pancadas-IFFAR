<?php
// Incluir aqui a lógica de sessão e verificação, se necessário
// session_start();
// include("config/verifica.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Monitoramento de Treino</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script type="text/javascript" src="./js/jquery-3.7.1.min.js"></script>
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            padding: 1.5rem;
            background-color: #212529;
            color: #fff;
        }
        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
        }
        .sidebar .nav-link .bi {
            margin-right: 0.8rem;
        }
        .sidebar-header {
            font-size: 1.5rem;
            font-weight: bold;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
            border-bottom: 1px solid #495057;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <i class="bi bi-speedometer2"></i> Painel
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="interface.html">
                    <i class="bi bi-bar-chart-line-fill"></i> Dados Atuais
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="relatorios.php">
                    <i class="bi bi-file-earmark-text"></i> Relatórios
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-gear"></i> Opções
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <h1 class="h2 mb-4">Relatório de Treino</h1>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtrar Dados</h5>
            </div>
            <div class="card-body">
                <form class="row gx-3 gy-2 align-items-center">
                    <div class="col-sm-auto">
                        <label class="visually-hidden" for="filtro">Filtrar por</label>
                        <select class="form-select" name="filtro" id="filtro" title="informa o filtro" required>
                            <option value="dia" selected>Por Dia</option>
                            <option value="semana">Por Semana</option>
                            <option value="mês">Por Mês</option>
                        </select>
                    </div>
                    <div class="col-sm-auto">
                        <label class="visually-hidden" for="ordem">Ordenar por</label>
                        <select class="form-select" name="ordem" id="ordem" title="ordem">
                            <option value="crescente">Crescente</option>
                            <option value="decrescente">Decrescente</option>
                        </select>
                    </div>
                    <div class="col-sm-auto">
                        <button type="button" class="btn btn-primary" onclick="consultarDados()">
                            <i class="bi bi-search"></i> Consultar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
             <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-table"></i> Resultados</h5>
                <button class="btn btn-sm btn-success">
                    <i class="bi bi-download"></i> Fazer Download
                </button>
            </div>
            <div class="card-body">
                <div id="resultado">
                    <p class="text-muted">Os resultados da sua consulta aparecerão aqui.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function consultarDados(){
            var filtro = document.getElementById("filtro").value;
            var ordem = document.getElementById("ordem").value;

            // Feedback visual para o usuário
            $("#resultado").html('<p class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div> Carregando dados...</p>');

            $.ajax({
                type: "POST",
                url: "config/consultaTreino.php",
                data: { filter_type: filtro, order: ordem },
                success: function(result){
                    console.log("Dados recebidos com sucesso.");
                    $("#resultado").html(result);
                },
                error: function (xhr, status, error){
                    console.error("Erro na requisição AJAX: " + status + " - " + error);
                    $("#resultado").html('<div class="alert alert-danger"><strong>Erro!</strong> Não foi possível carregar os dados. Tente novamente.</div>');
                }
            });
        }
    </script>
</body>
</html>