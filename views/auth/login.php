<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-lg p-5 rounded-4" style="max-width: 500px; width: 150%;">

        <h2 class="text-center mb-4">Login</h2>

            <form action="verifLogin.php" method="post">

                <div class="mb-3">
                    <label for="username" class="form-label">E-mail</label>
                    <input type="username" class="form-control" id="username" name="username" placeholder="Digite seu e-mail" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Senha:</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Digite sua senha:" required>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="lembrar">
                        <label class="form-check-label" for="lembrar">Lembrar de mim.</label>
                </div>
            </div>

                <button type="submit" class="btn btn-primary w-100">Entrar</button>

                <div class="text-center mt-3">
                    <small>Não tem conta? <a href="registroLogin.php">Crie uma aqui</a></small>
                </div>
                
            </form>
        </div>
    </div>
</body>
</html>
