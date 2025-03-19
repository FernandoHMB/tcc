<x-app-layout>
    <x-slot name="header">
    </x-slot>
    <div class="sidebar">
        <nav class="navbar navbar-expand-md navbar-light bg-light">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/profile/filter">
                            <i class="fas fa-user"></i> Perfil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/flows/7">
                            <i class="fas fa-money-bill-wave"></i> Fluxo de Caixa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/category/filter">
                            <i class="fas fa-tags"></i> Categorias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/types/2">
                            <i class="fas fa-list"></i> Tipos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/association/filter">
                            <i class="fas fa-link"></i> Associações
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/conciliation/filter">
                            <i class="fas fa-file-invoice-dollar"></i> Fechamento de Caixa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/flow/report">
                            <i class="fas fa-chart-bar"></i> Relatório
                        </a>

                       
                    </li>
                </ul>
                <?php
       $entrada = [];
       $saida = [];
       foreach ($receitas as $vlr) {
        array_push($entrada, intval($vlr));
       }

       foreach ($despesas as $vlr) {
        array_push($saida, intval($vlr));
       }
       
       $entrada = json_encode($entrada);
       $saida = json_encode($saida);

        ?>
            </div>
        </nav>
    </div>
        
    
    <div class="row">
        <div class="col-md-8">
            <div>
                <canvas id="myChart"></canvas>
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    var entrada = {{ $entrada }};
                    var saida = {{ $saida }};
    
                    var data = {
                        labels: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
                        datasets: [
                            {
                                label: 'Entrada',
                                backgroundColor: 'rgba(0, 255, 9, 122)',
                                data: entrada
                            },
                            {
                                label: 'Saída',
                                backgroundColor: 'rgba(204, 0, 0, 100)',
                                data: saida
                            }
                        ]
                    };
    
                    // Configuração do gráfico
                    var config = {
                        type: 'bar',
                        data: data,
                        options: {
                            responsive: true,
                            scales: {
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Mês'
                                    }
                                },
                                y: {
                                    title: {
                                        display: true,
                                        text: 'Valores'
                                    }
                                }
                            }
                        }
                    };
    
                    var myChart = new Chart(document.getElementById('myChart'), config);
                </script>
            </div>
        </div>
    </div>
    
    
<?php
       $entradasLine = [];
        foreach ($receitasLine as $vlr){
            array_push($entradasLine, intval($vlr));
        }
        $entradasLine = json_encode($entradasLine);
        ?>
<div>
    <canvas id="lineChart"></canvas>
    <script>

        var entradasLine =  {{ $entradasLine }};
        document.addEventListener('DOMContentLoaded', function () {
            var ctx = document.getElementById('lineChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
                    datasets: [{
                        label: 'Valor objetivo do mês',
                        data: entradasLine,
                        backgroundColor: 'rgba(0, 123, 255, 0.5)',
                        borderColor: 'rgba(0, 123, 255, 1)',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</div>



<?php 
/*$entrada = [];
$saida = [];
foreach ($receitas as $vlr) {
 array_push($entrada, intval($vlr));
}

foreach ($despesas as $vlr) {
 array_push($saida, intval($vlr));
}

$entrada = json_encode($entrada);
$saida = json_encode($saida);
*/
 ?>

<?php
       $entradasDAY = [];
       $entradasVLR = [];
       $saidasDAY = [];
       $saidasVLR = [];

       /*
        foreach ($receitasDAY as $vlr){
            array_push($entradasDAY, intval($vlr));
        }


        foreach ($despesasDAY['dia'] as $vlr) {
             array_push($saidasDAY, $vlr);
        }
    */
        for($i = 0; $i < count($receitasDAY); $i++){
            array_push($entradasDAY, $receitasDAY[$i]['dia']);
            array_push($entradasVLR, $receitasDAY[$i]['valor']);
        }

        
        for($i = 0; $i < count($despesasDAY); $i++){
            array_push($saidasDAY, $despesasDAY[$i]['dia']);
            array_push($saidasVLR, $despesasDAY[$i]['valor']);
        }


        $entradasDAY = json_encode($entradasDAY);
        $entradasVLR = json_encode($entradasVLR);
        $saidasDAY = json_encode($saidasDAY);
        $saidasVLR = json_encode($saidasVLR);

       
       
    ?>
<script>

</script>
<div>
    <canvas id="Line2Chart"></canvas>
    <script>

        var receitasDAY = <?= $entradasDAY ?>;
        var receitasVLR = <?= $entradasVLR ?>;
        var despesasDAY = <?= $saidasDAY ?>;
        var despesasVLR = <?= $saidasVLR ?>;
        
        document.addEventListener('DOMContentLoaded', function () {
            var ctx = document.getElementById('Line2Chart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: despesasDAY,
                    datasets: [{
                        label: 'RECEITAS',
                        data: receitasVLR,
                        backgroundColor: 'rgba(0, 123, 255, 1)',
                        borderColor: 'rgba(0, 123, 255, 1)',
                        borderWidth: 2
                    },
                    {
                        label: 'DESPESAS',
                        data: despesasVLR,
                        backgroundColor: 'rgba(255, 0, 0, 1)',
                        borderColor: 'rgba(255, 0, 0, 0.5)',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</div>
    
    <style>
        /* Estilos gerais da página */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* Estilos para a barra lateral */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px; /* Aumentar a largura da barra lateral */
            padding: 20px;
            box-shadow: 0 0px 10px rgba(0, 0, 0, 0.8);
            background-color: #f8f9fa;
            overflow-y: auto;
        }

        .sidebar .navbar-nav {
            width: 100%;
        }

        .sidebar .nav-item {
            margin-bottom: 5px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            font-size: 18px;
            color: #6c757d;
            transition: background-color 0.3s ease;
            padding: 8px 10px;
            border-radius: 4px;
            text-decoration: none;
        }

        .sidebar .nav-link:hover {
            background-color: #e9ecef;
        }

        .sidebar .nav-link.active {
            background-color: #e9ecef;
            font-weight: bold;
        }

        #myChart {
            max-width: 800px;
            max-height: 400px;
            margin-left: 280px; /* Ajustar a margem esquerda do gráfico */
        }

        #lineChart {
            width: 400px;
            height: 400px;
            padding-left: 300px;   
            padding-right: 100px;   
        }

        #Line2Chart{
            width: 400px;
            height: 400px;
            padding-left: 300px;   
            padding-right: 100px;   
        }
    </style>
</x-app-layout>