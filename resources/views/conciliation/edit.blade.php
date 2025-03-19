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
        <form action="/conciliation/update" method="POST">
            @csrf
            <h1 class="mb-4">Atualizar saldo do mês!</h1>
            <input type="hidden" name="id" id="id" value="{{ $conciliation->id }}"/>

            <div class="mb-3">
                <label for="init" class="form-label">Saldo Inicial:</label>
                <input type="decimal" name="init" id="init" class="form-control" value="{{ $conciliation->init }}"/>
            </div>
            
            <div class="mb-3">
                <label for="finish" class="form-label">Saldo Final:</label>
                <input type="decimal" name="finish" id="finish" class="form-control" value="{{ $conciliation->finish }}"/>
            </div>
            
            <div class="mb-3">
                <label for="closing" class="form-label">DATA:</label>
                <input type="date" name="closing" id="closing" class="form-control" value="{{ $conciliation->closing }}"/>
            </div>
            
            <div class="mb-3">
                <label for="user_id" class="form-label">Selecione o Usuario</label>
                <select name="user_id" id="user_id" class="form-select">
                    @foreach ($users as $user)
                    @if ($conciliation->user_id == $user->id)
                        <option value="{{ $user->id }}" selected>{{ $user->name }}</option>
                    @else
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endif
                    @endforeach
                </select>
            </div>
        
            <button type="submit" class="btn btn-primary">Atualizar Saldo</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
