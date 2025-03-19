<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Categoria</title>
</head>
<body>
    <div class="container">
        <h1 class="mt-3 mb-4">Categoria</h1>
        <br>
        <form class="mb-3" method="GET" action="{{ route('category.filter') }}">
            <div class="input-group">
                <input type="text" class="form-control" name="filtro" placeholder="Filtrar por descrição...">
                <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
            </div>
        </form>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descrição</th>
                    <th>Deletar/Atualizar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->description }}</td>
                    <td> 
                        <a href="/category/delete/{{ $category->id }}" class="btn btn-danger">Deletar</a> 
                        <a href="/category/edit/{{ $category->id }}" class="btn btn-primary">Atualizar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a class="btn btn-dark mb-3" href="/dashboard">Voltar ao Dashboard</a>
        <a href="/category/create" class="btn btn-primary mb-3">Adicionar nova Categoria</a>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
