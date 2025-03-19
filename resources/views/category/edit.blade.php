<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Atualizar Categoria</title>
</head>
<body>
    <div class="container">
        <form action="/category/update" method="POST" class="mt-5">
            @csrf
            <h1>Atualizar uma Categoria</h1>
            <div class="mb-3">
                <input type="hidden" name="id" id="id" value="{{ $category->id }}"/>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição:</label>
                <input type="text" name="description" id="description" class="form-control" value="{{ $category->description }}"/>
            </div>
            <button type="submit" class="btn btn-primary">Atualizar Categoria</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
