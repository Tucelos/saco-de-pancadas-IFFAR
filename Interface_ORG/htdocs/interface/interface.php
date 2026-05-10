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

    <script type="text/javascript" src="./js/jquery-3.7.1.min.js"></script>

    <link rel="stylesheet" href="css/interface.css">
    <script src="js/chart.umd.min.js"></script>
    <!--<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>-->
    <title>Interface de dados</title>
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

</head>

<body>
    <div class="container_usuario">
        <!--<img src="img/account-circle-line_200px.jpg" alt="imagem do usuário">-->
        <div>
            <table>
                <tr>
                    <td>Nome:
                        <?php echo $nome ?>
                    </td>
                    <td>. Id usuario:
                        <?php echo $id ?>
                    </td>
                    <td>. Faixa:
                        <?php echo $faixa ?>
                    </td>
                </tr>
            </table>
        </div>
        <a id="sair" href="config/logOut.php"><button>sair</button></a>
    </div>
<!--    <nav>
        <a href="opcoes.php"><sub>Opções</sub></a>
        <a href="relatorios.php"><sub>Relatórios</sub></a>
        <a href="dados.php"><sub>Dados</sub></a>
    </nav>

-->
    <div class="container">
        <span>
            <div class="container_dados">
                <span>
                    <h2 id="golpe"></h2>
                    <table>
                        <tr>
                            <td>aceleração:</td>
                            <td id="acel"></td>
                            <td>m/s²</td>
                        </tr>
                        <tr>
                            <td>velocidade:</td>
                            <td id="vel"></td>
                            <td>m/s</td>
                        </tr>
                        <tr>
                            <td>força:</td>
                            <td id="forca"></td>
                            <td>N</td>
                        </tr>
                        <tr>
                            <td>Tempo:</td>
                            <td id="tempo"></td>
                            <td>ms</td>
                        </tr>
                    </table>
                </span>
                <span>
                    <h2 id="media">Média</h2>
                    <table>
                        <tr>
                            <td>aceleração:</td>
                            <td id="mediaAcel"></td>
                            <td>m/s²</td>
                        </tr>
                        <tr>
                            <td>velocidade:</td>
                            <td id="mediaVel"></td>
                            <td>m/s</td>
                        </tr>
                        <tr>
                            <td>força:</td>
                            <td id="mediaForca"></td>
                            <td>N</td>
                        </tr>
                        <tr>
                            <td>Tempo:</td>
                            <td id="tempoMedio"></td>
                            <td>ms</td>
                        </tr>
                    </table>
                </span>
                <span>
                    <h2>Melhores valores: </h2>
                    <table>
                        <tr>
                            <td>aceleração:</td>
                            <td id="maxAcel"></td>
                            <td>m/s²</td>
                        </tr>
                        <tr>
                            <td>velocidade:</td>
                            <td id="maxVel"></td>
                            <td>m/s</td>
                        </tr>
                        <tr>
                            <td>força:</td>
                            <td id="maxForca"></td>
                            <td>N/m</td>
                        </tr>
                        <tr>
                            <td>Tempo mínino:</td>
                            <td id="tempoMinimo"></td>
                            <td>ms</td>
                        </tr>

                    </table>
                </span>
            </div>
            <div class="container_graficos">
                <div>
                    <canvas id="graficoAcel" width="300" height="300"></canvas>
                </div>
                <div>
                    <canvas id="graficoVel" width="300" height="300"></canvas>
                </div>
                <div>
                    <canvas id="graficoTempo" width="300" height="300"></canvas>
                </div>
                <div>
                    <canvas id="graficoLinha" width="500" height="400"></canvas>
                </div>
                <div>
                    <canvas id="graficoLinhaTempo" width="500" height="400"></canvas>
                </div>
            </div>
        </span>

    </div>


    <script>
        // variéveis para dados dos gráficos atualizados
        var dataAcel;
        var dataMaxAcel;
        var dataVel;
        var dataMaxVcel;
        var dataTempo;
        var dataMinTempo;
        var dataLinhaAcel = [];
        var dataLinhaTempo = [];
        var dataLinhaNum = [];

        atualizaGraficos();
        function atualizaGraficos() {
            $.ajax({
                url: 'config/atualizaGraficos.php',
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    // dados json
                    dataAcel = data.aceleracao;
                    dataMaxAcel = data.acelMax;
                    dataVel = data.velocidade;
                    dataMaxVel = data.velMax;
                    dataTempo = data.tempo;
                    dataMinTempo = data.tempoMin;
                    dataLinhaAcel = data.aceleracaoes;
                    dataLinhaTempo = data.tempos;
                    dataLinhaNum = data.numGolpes;
                    // troca dos valores dos gráficos
                    barraAcel.data.datasets[0].data[0] = dataAcel;
                    barraAcel.data.datasets[0].data[1] = dataMaxAcel;
                    barraAcel.update(); // atualização do respectivo gráfico
                    barraVel.data.datasets[0].data[0] = dataVel;
                    barraVel.data.datasets[0].data[1] = dataMaxVel;
                    barraVel.update();
                    barraTempo.data.datasets[0].data[0] = dataTempo;
                    barraTempo.data.datasets[0].data[1] = dataMinTempo;

                    linhaAcel.data.labels = dataLinhaNum;
                    linhaAcel.data.datasets[0].data = dataLinhaAcel;
                    linhaAcel.update();
                    linhaTempo.data.labels = dataLinhaNum;
                    linhaTempo.data.datasets[0].data = dataLinhaTempo;
                    linhaTempo.update();

                    console.log("atualiza grafico!");
                    // Atualizar o gráfico com os dados recebidos
                    // Exemplo usando Chart.js


                },
                error: function (error) {
                    console.log('Erro ao obter dados:', error);
                }
            });
        }


        /* gráfico de barra acelerações */
        Chart.defaults.color = '#000';
        Chart.defaults.font.size = 18;
        const ctx = document.getElementById("graficoAcel").getContext('2d');
        console.log(dataAcel);
        var barraAcel = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['atual', 'máxima'],
                datasets: [{
                    label: 'Aceleração',
                    borderColor: "darkred",
                    backgroundColor: "#ed0909",
                    data: [dataAcel, dataMaxAcel],
                    borderWidth: 2
                }]
            },
            options: {
                aspectRatio: 0.8,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'm/s²'
                        },
                        grid: {
                            color: "black",
                        }
                    },
                    x: {
                        grid: {
                            color: "black",
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Atual x melhor aceleração'
                    },
                    legend: {
                        labels: {
                            font: {
                                size: 18
                            }
                        }
                    }
                }
            }
        });

        /* gráfico de barra tempo */
        const ctx0 = document.getElementById("graficoTempo");

        var barraTempo = new Chart(ctx0, {
            type: 'bar',
            data: {
                labels: ['atual', 'mínimo'],
                datasets: [{
                    label: 'tempo',
                    borderColor: "darkgreen",
                    backgroundColor: "#24dd3a",
                    data: [<?php echo $tempo ?>, <?php echo $minTempo ?>],
                    borderWidth: 2
                }]
            },
            options: {
                aspectRatio: 0.8,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'milissegundos'
                        }, grid: {
                            color: "black",
                        }
                    },
                    x: {
                        grid: {
                            color: "black",
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Atual x menor tempo'
                    },
                    legend: {
                        labels: {
                            font: {
                                size: 18
                            }
                        }
                    }
                }
            }
        });
        /* gráfico de barra velocidades */
        const ctx1 = document.getElementById("graficoVel");

        var barraVel = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['atual', 'máxima'],
                datasets: [{
                    label: 'velocidade',
                    backgroundColor: "darkblue",
                    data: [<?php echo $velocidade ?>, <?php echo $maxVel ?>],
                    borderWidth: 1
                }]
            },
            options: {
                aspectRatio: 0.8,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'm/s'
                        },
                        grid: {
                            color: "black",
                        }
                    },
                    x: {
                        grid: {
                            color: "black",
                        },
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Atual x melhor velocidade'
                    },
                    legend: {
                        labels: {
                            font: {
                                size: 18
                            }
                        }
                    }
                }
            }
        });
        /* gráfico de linha acelerações */
        var ctx2 = document.getElementById('graficoLinha').getContext('2d');

        var linhaAcel = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                datasets: [{
                    labels: ['Golpe número'],
                    label: 'acelerações por golpe',
                    backgroundColor: "darkred",
                    data: <?php echo json_encode($aceleracaoes) ?>,
                    borderColor: 'darkred',
                    fill: {
                        target: 'origin',
                        above: 'rgb(220, 0, 0)',   // Area will be red above the origin
                        below: 'rgb(0, 0, 255)'    // And blue below the origin
                    }
                }]
            },
            options: {
                scales: {
                    x: {
                        grid: {
                            color: "black",
                        },
                        title: {
                            display: true,
                            text: 'número do golpe',
                        }
                    },
                    y: {
                        grid: {
                            color: "black",
                        },
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'm/s²',
                        }
                    }
                },
                elements: {
                    line: {
                        fill: true
                    },
                    point: {
                        radius: ["10"],
                        backgroundColor: "darkred"
                    }
                },
                plugins: {
                    title: {
                        display: false,
                        text: 'acelerações x número do golpe'
                    },
                    legend: {
                        labels: {
                            font: {
                                size: 18
                            }
                        }
                    }
                },


            }

        });
        /* gráfico de linha acelerações */
        var ctx3 = document.getElementById('graficoLinhaTempo').getContext('2d');

        var linhaTempo = new Chart(ctx3, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($numGolpes) ?>,
                datasets: [{
                    labels: ['Golpe número'],
                    label: 'tempos por golpe',
                    backgroundColor: "darkgreen",
                    data: <?php echo json_encode($tempos) ?>,
                    borderColor: 'darkgreen',
                    color: '#24dd3a',
                    fill: {
                        target: 'origin',
                        above: '#24dd3a',   // Area will be red above the origin
                        below: 'rgb(10, 255, 0)'    // And blue below the origin
                    }
                }]
            },
            options: {
                scales: {
                    x: {
                        grid: {
                            color: "black",
                        },
                        title: {
                            display: true,
                            text: 'número do golpe',
                        }
                    },
                    y: {
                        grid: {
                            color: "black",
                        },
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'ms',
                        }
                    }
                },
                elements: {
                    line: {
                        fill: true
                    },
                    point: {
                        radius: ["10"],
                        backgroundColor: "darkgreen"
                    }
                },
                plugins: {
                    title: {
                        display: false,
                        text: 'tempos x número do golpe'
                    },
                    legend: {
                        labels: {
                            font: {
                                size: 18
                            }
                        }
                    }
                }
            }

        });


        setInterval(() => {
            atualizar();
            atualizaGraficos();
            console.log("intervalo de 10 seg     atualizou!");
        }, 10000);

    </script>

</body>

</html>