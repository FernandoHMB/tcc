<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Conciliation</title>
</head>
<body>
    <form class="container mt-5" action="/conciliation/store" method="POST">
        @csrf
        <h1 class="mb-3">Finalizar saldo do mês!</h1>
        <div class="row mb-3">
            <label for="init" class="col-sm-2 col-form-label">Saldo Inicial:</label>
            <div class="col-sm-10">
                <input type="decimal" class="form-control" name="init" id="init">
            </div>
        </div>
        <div class="row mb-3">
            <label for="finish" class="col-sm-2 col-form-label">Saldo Final:</label>
            <div class="col-sm-10">
                <input type="decimal" class="form-control" name="finish" id="finish">
            </div>
        </div>
        <div class="row mb-3">
            <label for="closing" class="col-sm-2 col-form-label">DATA:</label>
            <div class="col-sm-10">
                <input type="date" class="form-control" name="closing" id="closing">
            </div>
        </div>
        <div class="row mb-3">
            <label for="user_id" class="col-sm-2 col-form-label">Selecione o Usuário:</label>
            <div class="col-sm-10">
                <select class="form-select" name="user_id" id="user_id">
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-10 offset-sm-2">
                <input type="submit" class="btn btn-primary" value="Finalizar Saldo">
                <a class="btn btn-dark" href="/conciliations">Voltar</a>
            </div>
        </div>
    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
