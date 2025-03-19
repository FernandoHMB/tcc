<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>ADD Fluxo de Caixa</title>
</head>
<body>
    <div class="container my-4">
        <h1 class="mb-4">Adicionar Fluxo de Caixa</h1>
        <form action="/flow/store" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="cash" class="form-label">Valor:</label>
                <input type="decimal" class="form-control" name="cash" id="cash"/>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Data:</label>
                <input type="date" class="form-control" name="date" id="date"/>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição:</label>
                <input type="text" class="form-control" name="description" id="description"/>
            </div>
            <div class="mb-3">
                <label for="path" class="form-label">Arquivo:</label>
                <input type="file" class="form-control" name="path" id="path"/>
            </div>
            <div class="mb-3">
                <label for="type_id" class="form-label">Selecione um Tipo:</label>
                <select class="form-control" name="type_id" id="type_id">
                    @foreach ($types as $type)
                        <option value="{{ $type->id }}">{{ $type->description }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <input type="submit" class="btn btn-primary" value="Adicionar Fluxo de Caixa">
                <a class="btn btn-dark" href="/flows/7">Voltar</a>
            </div>
        </form>

        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
 