<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Tipo</title>
</head>
<body>
    <div class="container mt-3">
        <h1>Tipo</h1>
        <br>
        <form class="mb-3" method="get" action="/type/filter/{{ $filterType }}">
            @if($filterType == 1)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por ID...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
               </div>
            @elseif ($filterType == 2)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por Descrição...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                </div>
            @elseif ($filterType == 3)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por Objetivo...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                </div>
                @elseif ($filterType == 4)
                <div class="input-group">
                    <input type="text" class="form-control" name="filtro" placeholder="Filtrar por Categoria...">
                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
                </div>
            @endif
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descrição</th>
                    <th>Objetivo</th>
                    <th>Categoria</th>
                    <th>Deletar/Atualizar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($types as $type)
                <tr>
                    <td>{{ $type->id }}</td>
                    <td>{{ $type->description }}</td>
                    <td>{{ $type->objective }}</td>
                    <td>{{ $type->category->description }}</td>
                    <td> 
                        <a href="/type/delete/{{ $type->id }}" class="btn btn-danger">Deletar</a> 
                        <a href="/type/edit/{{ $type->id }}" class="btn btn-primary">Atualizar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a class="btn btn-dark mb-3" href="/dashboard">Voltar ao Dashboard</a>
        <a href="/type/create" class="btn btn-primary mb-3">Adicionar novo Tipo</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
