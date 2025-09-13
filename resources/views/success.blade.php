<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Internet liberada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card shadow-sm">
            <div class="card-body text-center">
              <h3 class="mb-3">Internet liberada!</h3>
              <p>Olá, <strong>{{ $name }}</strong>.</p>
              <p>Seu IP <strong>{{ $ip }}</strong> foi liberado para acesso.</p>
              <a href="/test-connection" class="btn btn-success">Testar conexão</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
