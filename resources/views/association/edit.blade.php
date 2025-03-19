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
    <div class="container mt-4">
        <form action="/association/update" method="POST">
            @csrf
            <h1 class="mb-4">Atualizando uma Associação</h1>
            <input type="hidden" name="id" id="id" value="{{ $association->id }}"/>

            <div class="mb-3">
                <label for="description" class="form-label">Descrição:</label>
                <input type="text" name="description" id="description" class="form-control" value="{{ $association->description }}"/>
            </div>

            <div class="mb-3">
                <label for="acronym" class="form-label">Sigla:</label>
                <input type="text" name="acronym" id="acronym" class="form-control" value="{{ $association->acronym }}"/>
            </div>
            
            <div class="mb-3">
                <label for="user_id" class="form-label">Selecione o Usuario:</label>
                <select name="user_id" id="user_id" class="form-select">
                    @foreach ($users as $user)
                        @if ($association->user_id == $user->id)
                            <option value="{{ $user->id }}" selected>{{ $user->email }}</option>
                        @else
                            <option value="{{ $user->id }}">{{ $user->email }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
        
            <button type="submit" class="btn btn-primary">Atualizar Associação</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
