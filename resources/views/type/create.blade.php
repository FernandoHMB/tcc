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
    <div class="container my-5">
        <form action="/type/store" method="POST" class="p-4 bg-light border rounded">
            @csrf
            <h1 class="mb-4">Adicionando um Tipo!</h1>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição:</label>
                <input type="text" name="description" id="description" class="form-control"/>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Selecione a Categoria:</label>
                <select name="category_id" id="category_id" class="form-select">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->description }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="objective" id="objective" class="form-check-input"/>
                <label for="objective" class="form-check-label">Objetivo</label>
            </div>
            <button type="submit" class="btn btn-primary">Adicionar Tipo</button>
            <a class="btn btn-dark" href="/types/2">Voltar</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
