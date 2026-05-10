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
    <title>Dashboard - Monitoramento de Treino</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script type="text/javascript" src="./js/jquery-3.7.1.min.js"></script>
    <script src="js/chart.umd.min.js"></script>
<script>
        // Função para atualizar os valores do golpe a cada 5 segundos
        function atualizar() {
            $.post('config/atualizaDados.php', function (dadosGolpe) {
                $('#golpe').html('Golpe: ' + dadosGolpe.golpe);
                $('#acel').html(dadosGolpe.aceleracao);
                $('#vel').html(dadosGolpe.velocidade);
                $('#forca').html(dadosGolpe.forca);
                $('#tempo').html(dadosGolpe.tempo);
                $('#maxAcel').html(dadosGolpe.acelMax);
                $('#maxVel').html(dadosGolpe.velMax);
                $('#maxForca').html(dadosGolpe.forcaMax);
                $('#tempoMinimo').html(dadosGolpe.tempoMin);
                $('#mediaAcel').html(dadosGolpe.mediaAceleracao);
                $('#mediaVel').html(dadosGolpe.mediaVelocidade);
                $('#mediaForca').html(dadosGolpe.mediaForca);
                $('#tempoMedio').html(dadosGolpe.mediaTempo)
            }, 'JSON');
        }
        // intervalo de atualização dos dados

        $(function () {
            atualizar();
            <?php include('config/arrayDados.php') ?>

        });

    </script>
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
            background-color: #212529; /* Dark background */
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
        .data-value {
            font-weight: bold;
            font-size: 1.2rem;
        }
        .list-group-item {
            border: none;
            padding: .5rem 0;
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
                <a class="nav-link active" href="interface.php">
                    <i class="bi bi-bar-chart-line-fill"></i> Dados Atuais
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="relatorios.php">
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

        <nav class="navbar navbar-expand-lg navbar-light bg-white rounded mb-4 shadow-sm">
            <div class="container-fluid">
                <div class="navbar-text">
                    <strong>Nome:</strong> <?php echo $nome; ?> |
                    <strong>ID:</strong> <?php echo $id; ?> |
                    <strong>Faixa:</strong> <?php echo $faixa; ?>
                </div>
                <a href="config/logOut.php" class="btn btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Sair
                </a>
            </div>
        </nav>

        <div class="row">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0" id="golpe">Golpe: ...</h5>
                    </div>
                    <ul class="list-group list-group-flush p-3">
                        <li class="list-group-item d-flex justify-content-between"><span>Aceleração:</span><span id="acel" class="data-value">... m/s²</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Velocidade:</span><span id="vel" class="data-value">... m/s</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Força:</span><span id="forca" class="data-value">... N</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Tempo:</span><span id="tempo" class="data-value">... ms</span></li>
                    </ul>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0" id="media">Média dos Golpes</h5>
                    </div>
                    <ul class="list-group list-group-flush p-3">
                        <li class="list-group-item d-flex justify-content-between"><span>Aceleração:</span><span id="mediaAcel" class="data-value">... m/s²</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Velocidade:</span><span id="mediaVel" class="data-value">... m/s</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Força:</span><span id="mediaForca" class="data-value">... N</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Tempo:</span><span id="tempoMedio" class="data-value">... ms</span></li>
                    </ul>
                </div>
            </div>

            <div class="col-xl-4 col-md-12 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="card-title mb-0">Melhores Valores</h5>
                    </div>
                    <ul class="list-group list-group-flush p-3">
                        <li class="list-group-item d-flex justify-content-between"><span>Aceleração Máx:</span><span id="maxAcel" class="data-value">... m/s²</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Velocidade Máx:</span><span id="maxVel" class="data-value">... m/s</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Força Máx:</span><span id="maxForca" class="data-value">... N/m</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Tempo Mínimo:</span><span id="tempoMinimo" class="data-value">... ms</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 mb-4"><div class="card shadow"><div class="card-body"><canvas id="graficoAcel"></canvas></div></div></div>
            <div class="col-lg-4 mb-4"><div class="card shadow"><div class="card-body"><canvas id="graficoVel"></canvas></div></div></div>
            <div class="col-lg-4 mb-4"><div class="card shadow"><div class="card-body"><canvas id="graficoTempo"></canvas></div></div></div>
            <div class="col-lg-6 mb-4"><div class="card shadow"><div class="card-body"><canvas id="graficoLinha"></canvas></div></div></div>
            <div class="col-lg-6 mb-4"><div class="card shadow"><div class="card-body"><canvas id="graficoLinhaTempo"></canvas></div></div></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        // Função para atualizar os valores do golpe
        function atualizar() {
            $.post('config/atualizaDados.php', function (dadosGolpe) {
                $('#golpe').html('Golpe: ' + dadosGolpe.golpe);
                $('#acel').html(dadosGolpe.aceleracao + ' m/s²');
                $('#vel').html(dadosGolpe.velocidade + ' m/s');
                $('#forca').html(dadosGolpe.forca + ' N');
                $('#tempo').html(dadosGolpe.tempo + ' ms');
                $('#maxAcel').html(dadosGolpe.acelMax + ' m/s²');
                $('#maxVel').html(dadosGolpe.velMax + ' m/s');
                $('#maxForca').html(dadosGolpe.forcaMax + ' N/m');
                $('#tempoMinimo').html(dadosGolpe.tempoMin + ' ms');
                $('#mediaAcel').html(dadosGolpe.mediaAceleracao + ' m/s²');
                $('#mediaVel').html(dadosGolpe.mediaVelocidade + ' m/s');
                $('#mediaForca').html(dadosGolpe.mediaForca + ' N');
                $('#tempoMedio').html(dadosGolpe.mediaTempo + ' ms');
            }, 'JSON');
        }

        // Variáveis para dados dos gráficos
        var dataAcel, dataMaxAcel, dataVel, dataMaxVel, dataTempo, dataMinTempo;
        var dataLinhaAcel = [], dataLinhaTempo = [], dataLinhaNum = [];

        // Função para atualizar os gráficos
        function atualizaGraficos() {
            $.ajax({
                url: 'config/atualizaGraficos.php',
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    dataAcel = data.aceleracao;
                    dataMaxAcel = data.acelMax;
                    dataVel = data.velocidade;
                    dataMaxVel = data.velMax;
                    dataTempo = data.tempo;
                    dataMinTempo = data.tempoMin;
                    dataLinhaAcel = data.aceleracaoes;
                    dataLinhaTempo = data.tempos;
                    dataLinhaNum = data.numGolpes;

                    if(typeof barraAcel !== 'undefined') {
                        barraAcel.data.datasets[0].data = [dataAcel, dataMaxAcel];
                        barraAcel.update();
                    }
                    if(typeof barraVel !== 'undefined') {
                        barraVel.data.datasets[0].data = [dataVel, dataMaxVel];
                        barraVel.update();
                    }
                    if(typeof barraTempo !== 'undefined') {
                        barraTempo.data.datasets[0].data = [dataTempo, dataMinTempo];
                        barraTempo.update();
                    }
                    if(typeof linhaAcel !== 'undefined') {
                        linhaAcel.data.labels = dataLinhaNum;
                        linhaAcel.data.datasets[0].data = dataLinhaAcel;
                        linhaAcel.update();
                    }
                    if(typeof linhaTempo !== 'undefined') {
                        linhaTempo.data.labels = dataLinhaNum;
                        linhaTempo.data.datasets[0].data = dataLinhaTempo;
                        linhaTempo.update();
                    }
                },
                error: function (error) {
                    console.log('Erro ao obter dados dos gráficos:', error);
                }
            });
        }

        // Inicialização quando o documento está pronto
        $(function () {
            atualizar();
            <?php include('config/arrayDados.php'); ?>
            initializeCharts();
            atualizaGraficos(); // Chame para carregar os dados iniciais dos gráficos

            setInterval(() => {
                atualizar();
                atualizaGraficos();
                console.log("Intervalo de 10 segundos: Dados e gráficos atualizados!");
            }, 10000);
        });

        // Centralizando a inicialização dos gráficos
        function initializeCharts() {
            Chart.defaults.color = '#343a40';
            Chart.defaults.font.size = 14;
            Chart.defaults.plugins.title.display = true;
            Chart.defaults.plugins.title.font = { size: 16 };
            Chart.defaults.responsive = true;
            Chart.defaults.maintainAspectRatio = false;

            // Gráfico de barra acelerações
            const ctxAcel = document.getElementById("graficoAcel").getContext('2d');
            window.barraAcel = new Chart(ctxAcel, {
                type: 'bar',
                data: {
                    labels: ['Atual', 'Máxima'],
                    datasets: [{ label: 'Aceleração (m/s²)', backgroundColor: 'rgba(237, 9, 9, 0.7)', data: [] }]
                },
                options: { plugins: { title: { text: 'Aceleração: Atual vs. Máxima' } } }
            });

            // Gráfico de barra tempo
            const ctxTempo = document.getElementById("graficoTempo").getContext('2d');
            window.barraTempo = new Chart(ctxTempo, {
                type: 'bar',
                data: {
                    labels: ['Atual', 'Mínimo'],
                    datasets: [{ label: 'Tempo (ms)', backgroundColor: 'rgba(36, 221, 58, 0.7)', data: [] }]
                },
                options: { plugins: { title: { text: 'Tempo: Atual vs. Mínimo' } } }
            });

            // Gráfico de barra velocidades
            const ctxVel = document.getElementById("graficoVel").getContext('2d');
            window.barraVel = new Chart(ctxVel, {
                type: 'bar',
                data: {
                    labels: ['Atual', 'Máxima'],
                    datasets: [{ label: 'Velocidade (m/s)', backgroundColor: 'rgba(0, 76, 255, 0.7)', data: [] }]
                },
                options: { plugins: { title: { text: 'Velocidade: Atual vs. Máxima' } } }
            });

            // Gráfico de linha acelerações
            const ctxLinhaAcel = document.getElementById('graficoLinha').getContext('2d');
            window.linhaAcel = new Chart(ctxLinhaAcel, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{ label: 'Acelerações por Golpe', data: [], borderColor: 'rgba(237, 9, 9, 1)', backgroundColor: 'rgba(237, 9, 9, 0.2)', fill: true, tension: 0.1 }]
                },
                options: { plugins: { title: { text: 'Histórico de Aceleração' } } }
            });

            // Gráfico de linha tempos
            const ctxLinhaTempo = document.getElementById('graficoLinhaTempo').getContext('2d');
            window.linhaTempo = new Chart(ctxLinhaTempo, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{ label: 'Tempos por Golpe', data: [], borderColor: 'rgba(36, 221, 58, 1)', backgroundColor: 'rgba(36, 221, 58, 0.2)', fill: true, tension: 0.1 }]
                },
                options: { plugins: { title: { text: 'Histórico de Tempo' } } }
            });
        }
    </script>
</body>
</html>