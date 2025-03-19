<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Perfil</title>
</head>
<body>
    <div class="container">
        <h1 class="mt-3">Perfil</h1>
        <br>
        <form class="mb-3" method="GET" action="{{ route('profile.filter') }}">
            <div class="input-group">
                <input type="text" class="form-control" name="filtro" placeholder="Filtrar por perfil...">
                <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Filtrar</button>
            </div>
        </form>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>profile</th>
                    <th>Deletar/Atualizar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($profiles as $profile)

                <tr>
                    <td>{{ $profile->id }}</td>
                    <td>{{ $profile->profile }}</td>
                    <td> 
                        <a class="btn btn-danger me-2" href="/profile/delete/{{ $profile->id }}">Deletar</a> 
                        <a class="btn btn-primary" href="/profile/edit/{{ $profile->id }}">Atualizar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a class="btn btn-dark mb-3" href="/dashboard">Voltar ao Dashboard</a>
        <a class="btn btn-primary mb-3" href="/profile/create">Adicionar novo Perfil</a>
    </div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>