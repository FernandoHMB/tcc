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
    <div class="container mt-5">
        <h1 class="mb-4">Atualizar Fluxo de Caixa</h1>
        <form action="/flow/update" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="id" value="{{ $flow->id }}"/>
            <div class="mb-3">
                <label for="cash" class="form-label">Valor:</label>
                <input type="decimal" class="form-control" name="cash" id="cash" value="{{ $flow->cash }}"/>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Data:</label>
                <input type="date" class="form-control" name="date" id="date" value="{{ $flow->date }}"/>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Descrição:</label>
                <input type="text" class="form-control" name="description" id="description" value="{{ $flow->description }}"/>
            </div>
            <div class="mb-3">
                <label for="path" class="form-label">Arquivo:</label>
                <input type="file" class="form-control" name="path" id="path" value="{{ $flow->path }}" accept=".png"/>
            </div>
            <div class="mb-3">
                <label for="user_id" class="form-label">Selecione o Usuario:</label>
                <select class="form-select" name="user_id" id="user_id">
                    @foreach ($users as $user)
                        @if ($flow->user_id == $user->id)
                            <option value="{{ $user->id }}" selected>{{ $user->email }}</option>
                        @else
                            <option value="{{ $user->id }}">{{ $user->email }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="type_id" class="form-label">Selecione um Tipo:</label>
                <select class="form-select" name="type_id" id="type_id">
                    @foreach ($types as $type)
                        @if ($flow->type_id == $type->id)
                            <option value="{{ $type->id }}" selected>{{ $type->description }}</option>
                        @else
                            <option value="{{ $type->id }}">{{ $type->description }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Atualizar Fluxo de Caixa</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
