<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Category</title>
</head>
<body>
    <div class="container">
        <form action="/category/store" method="POST">
            @csrf
            <h1 class="mt-3 mb-4">Adicionando uma Categoria!</h1>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição:</label>
                <input type="text" class="form-control" name="description" id="description">
            </div>
            <button type="submit" class="btn btn-primary">Adicionar Categoria</button>
            <a class="btn btn-dark" href="/categories">Voltar</a>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
