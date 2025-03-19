<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Fluxo de Caixa</title>
</head>
<body>
    <div class="container">
        <h1 class="mt-3">Fluxo de Caixa</h1>
        <br>
        <form class="mb-3" method="get" action="/flow/filter/{{ $filterType }}">
            @if($filterType == 1)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por ID...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
               </div>
            @elseif ($filterType == 2)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por Saldo...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                </div>
            @elseif ($filterType == 3)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por Data...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                </div>
            @elseif ($filterType == 4)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por Descrição...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                </div>
            @elseif ($filterType == 5)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por Usuario...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                </div>
            @elseif ($filterType == 6)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por Type...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                </div>
            @elseif ($filterType == 7)
                    <div>
                        <label class="form-label">Selecione o Mês:</label>
                    </div>
                    <div class="input-group">
                        <select class="form-select" id="month" name="month" >
                            <option value="01">Janeiro</option>
                            <option value="02">Fevereiro</option>
                            <option value="03">Março</option>
                            <option value="04">Abril</option>
                            <option value="05">Maio</option>
                            <option value="06">Junho</option>
                            <option value="07">Julho</option>
                            <option value="08">Agosto</option>
                            <option value="09">Setembro</option>
                            <option value="10">Outubro</option>
                            <option value="11">Novembro</option>
                            <option value="12">Dezembro</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                    </div>
            @endif
        <br>

        <h3 class="text">
            Saldo Geral: <span class="text-dark">{{ $total['total'] }}</span>
             - Saldo Parcial: <span class="text-dark">{{ $totalparcial }}</span> 
              // Receita Total: <span class="text-success">{{ $total['receita'] }}</span>
               - Despesa Total: <span class="text-danger">{{ $total['despesa'] }}</span></h3>
              


        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Saldo</th>
                    <th>Data</th>
                    <th>Descrição</th>
                    <th>Usuario</th>
                    <th>Type</th>
                    <th>Deletar/Atualizar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($flows as $flow)
                <tr>
                    <td>{{ $flow->id }}</td>
                    <td>{{ $flow->cash }}</td>
                    <td>{{ $flow->date }}</td>
                    <td>{{ $flow->description }}</td>
                    <td>{{ $flow->user->name }}</td>
                    <td>{{ $flow->type->description }}</td>
                    <td> 
                        <a href="/flow/delete/{{ $flow->id }}" class="btn btn-danger">Deletar</a> 
                        <a href="/flow/edit/{{ $flow->id }}" class="btn btn-primary">Atualizar</a>
                        <a href="{{ url("uploads/{$flow->path}") }}">Ver</a>
                        <img src="{{ url("uploads/{$flow->path}") }}" width="40px"/>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a class="btn btn-dark mb-3" href="/dashboard">Voltar ao Dashboard</a>
        <a href="/flow/create" class="btn btn-primary mb-3">Adicionar novo Fluxo de Caixa</a>

        @if ($filterType == 7)
            <a href="/flow/closing/{{ $month }}" class="btn btn-danger mb-3">Finalizar Mês</a>
        @endif
        


    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>