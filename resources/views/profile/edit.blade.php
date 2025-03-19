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
        <div class="row justify-content-center mt-5">
            <div class="col-lg-6">
                <h1 class="mb-4">Atualizar um Perfil</h1>
                <form action="/profile/update" method="POST">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ $profile->id }}"/>
                    <div class="mb-3">
                        <label for="profile" class="form-label">Perfil:</label>
                        <input type="text" name="profile" id="profile" value="{{ $profile->profile }}" class="form-control"/>
                    </div>
                    <div class="d-grid">
                        <input type="submit" value="Atualizar Perfil" class="btn btn-primary"/>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>