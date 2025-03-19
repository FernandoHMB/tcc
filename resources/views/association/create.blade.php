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
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <form action="/association/store" method="POST" class="border p-5">
                    @csrf
                    <h1 class="mb-4">Adicionando uma Associação!</h1>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição:</label>
                        <input type="text" name="description" id="description" class="form-control"/>
                    </div>
                    <div class="mb-3">
                        <label for="acronym" class="form-label">Sigla:</label>
                        <input type="text" name="acronym" id="acronym" class="form-control"/>
                    </div>
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Selecione o Usuario:</label>
                        <select name="user_id" id="user_id" class="form-select">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->email }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Adicionar Associação</button>
                    <a class="btn btn-dark" href="/associations">Voltar</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
