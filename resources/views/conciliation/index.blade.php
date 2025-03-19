<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Conciliation</title>
    <style>
        .titulo {
          color: rgb(0, 128, 255); /* Define a cor do texto para azul */
          font-size: 50px; /* Define o tamanho da fonte para 30 pixels */
        }
      </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="titulo">Fechamento de Caixa</h1>
            <br>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Fechamento</th>
                    <th scope="col">Saldo Inicial</th>
                    <th scope="col">Saldo Final</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($conciliations as $conciliation)
                <tr>
                    @php
                    $meses = [
                        1 => 'Janeiro',
                        2 => 'Fevereiro',
                        3 => 'Março',
                        4 => 'Abril',
                        5 => 'Maio',
                        6 => 'Junho',
                        7 => 'Julho',
                        8 => 'Agosto',
                        9 => 'Setembro',
                        10 => 'Outubro',
                        11 => 'Novembro',
                        12 => 'Dezembro'
                    ];
                    $monthEscrito = $meses[$conciliation->month];
                @endphp
                    <th>{{ $conciliation->id }}</th>
                    <td>{{ $monthEscrito }}</td>
                    <td>{{ $conciliation->init }}</td>
                    <td>{{ $conciliation->finish }}</td>
                    
                </tr>
                @endforeach
            </tbody>
        </table>
        <a class="btn btn-dark mb-3" href="/dashboard">Voltar ao Dashboard</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
