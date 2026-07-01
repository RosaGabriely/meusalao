<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crie sua Conta.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">
    <div class="card p-4 shadow rounded-4" style="width: 100%; max-width: 400px;">
        <h3 class="text-center mb-4">Criar Conta.</h3>

    <form action="salvarRegistro.php" method="post">
        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">Senha:</label>
            <input type="senha" class="form-control" id="senha" name="senha" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Registrar</button>

        <div class="text-center mt-3">
            <small>Já tem conta? <a href="login.php">Faça Login.</a></small>
        </div>
         
    </form>

    </div>

</div>

    
</body>
</html>