<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Associação</title>
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Associação</h1>
        <br>
        <form class="mb-3" method="GET" action="{{ route('association.filter') }}">
            <div class="input-group">
                <input type="text" class="form-control" name="filtro" placeholder="Filtrar por descrição...">
                <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
            </div>
        </form>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descrição</th>
                    <th>Sigla</th>
                    <th>Deletar/Atualizar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($associations as $association)
                <tr>
                    <td>{{ $association->id }}</td>
                    <td>{{ $association->description }}</td>
                    <td>{{ $association->acronym }}</td>
                    <td> 
                        <a href="/association/delete/{{ $association->id }}" class="btn btn-danger btn-sm">Deletar</a> 
                        <a href="/association/edit/{{ $association->id }}" class="btn btn-primary btn-sm">Atualizar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a class="btn btn-dark mb-3" href="/dashboard">Voltar ao Dashboard</a>
        <a href="/association/create" class="btn btn-primary mb-3">Adicionar nova Associação</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
