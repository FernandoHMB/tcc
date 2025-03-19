<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Adicionar Perfil</title>
</head>
<body class="container mt-5">
    <form action="/profile/store" method="POST" class="border rounded p-4 shadow-lg">
        @csrf
        <h1 class="mb-4">Adicionando um Perfil!</h1>
        <div class="mb-3">
            <label for="profile" class="form-label">Perfil:</label>
            <input type="text" class="form-control" name="profile" id="profile" required/>
        </div>
        <button type="submit" class="btn btn-primary">Adicionar Perfil</button>
        <a class="btn btn-dark" href="/profiles">Voltar</a>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
