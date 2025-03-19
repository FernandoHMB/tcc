<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Fechamento</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-4">Dados do Fechamento</h1>
        <div class="row mt-4">
            
            <div class="col-md-6">
                <h3 class="mb-4">Dados Fixos</h3>
                <div class="card" style="width: 25rem;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <p class="fw-bold">Data:</p>
                                <p class="fw-bold">Mês:</p>
                                <p class="fw-bold">User ID:</p>
                                <p class="fw-bold">Saldo Inicial:</p>
                                <p class="fw-bold">Saldo Final:</p>
                            </div>
                            <div class="col-8">
                                <p class="text-muted">{{ $date }}</p>
                                <p class="text-muted">{{ $month }}</p>
                                <p class="text-muted">{{ $user_id }}</p>
                                <p class="text-muted">{{ $saldo_inicial }}</p>
                                <p class="text-muted">{{ $saldo_final }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <form action="/conciliation/store" method="POST">
                    @csrf
                    <h3>Dados Possiveis Alterar</h3>
                    <div class="mb-3">
                        <label for="closing" class="form-label">Data:</label>
                        <input type="text" class="form-control" name="closing" id="closing" value="{{ $date }}">
                    </div>
                    <div class="mb-3">
                        <label for="month" class="form-label">Mês:</label>
                        <input type="text" class="form-control" name="month" id="month" value="{{ $month }}">
                    </div>
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User ID:</label>
                        <input type="text" class="form-control" name="user_id" id="user_id" value="{{ $user_id }}">
                    </div>
                    <div class="mb-3">
                        <label for="init" class="form-label">Saldo Inicial:</label>
                        <input type="text" class="form-control" name="init" id="init" value="{{ $saldo_inicial }}">
                    </div>
                    <div class="mb-3">
                        <label for="finish" class="form-label">Saldo Final:</label>
                        <input type="text" class="form-control" name="finish" id="finish" value="{{ $saldo_final + $saldo_inicial }}">
                    </div>

                    <input type="submit" class="btn btn-primary" value="Confirmar Fechamento">
                    <a class="btn btn-dark" href="/flows/7">Voltar</a>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
