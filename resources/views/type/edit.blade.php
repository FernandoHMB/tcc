<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Teste</title>
</head>
<body>
    <div class="container">
        <form action="/type/update" method="POST">
            @csrf
            <h1 class="my-4">Atualizar um Tipo!</h1>
            <input type="hidden" name="id" id="id" value="{{ $type->id }}"/>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição:</label>
                <input type="text" name="description" id="description" class="form-control" value="{{ $type->description }}"/>
            </div>
        
            <div class="mb-3">
                <label for="category_id" class="form-label">Selecione a Categoria</label>
                <select name="category_id" id="category_id" class="form-select">
                    @foreach ($categories as $category)
                        @if ($type->category_id == $category->id)
                            <option value="{{ $category->id }}" selected>{{ $category->description }}</option>
                        @else
                            <option value="{{ $category->id }}">{{ $category->description }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="mb-3 form-check">
                @if ($type->objective==0)
                    <input type="checkbox" name="objective" id="objective" class="form-check-input"/>
                @else
                    <input type="checkbox" name="objective" id="objective" class="form-check-input" checked/>
                @endif
                <label for="objective" class="form-check-label">Objetivo</label>
            </div>
            <button type="submit" class="btn btn-primary">Atualizar Tipo</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
