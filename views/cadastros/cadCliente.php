<?php
//para edição
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

//array que vai armazenar os dados do cliente, caso seja feita a edição
$cliente = [
    'idclientes' => '',
    'nomecliente' => '',
    'cpf' => '',
    'telefone' => '',
    'email' => '',
    'datanascimento' => '',
    'sexo' => '',
    'observacao' => ''
];

//verificar se o id foi passado pela url, ex: cadCliente.php?idpk=5).
if (isset($_GET['idclientes'])) {
    $idC = intval($_GET['idclientes']);
    $sqlC = "SELECT * FROM clientes WHERE idclientes = $idC";

    //executa o sql no bd
    $result = $conexao->query($sqlC);

    //verifica se a consulta funcionou resul é verdadeiro, e se encontrou 1 registro
    if ($result && $result->num_rows === 1) {

        //se encontrou a pessoa, salva os dados no array cliente
        $cliente = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>Cliente não encontrada!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color: #121212;">
                <h4 class="mb-0">Cadastro de Clientes
                    <a href="?pg=pglistacliente" class="btn btn-primary float-end">
                        <i class="bi bi-list-columns"></i>
                        Lista de Clientes</a>
                </h4>
            </div>

            <div class="card-body">
                <form action="includes/acoes/clientes/salvarCliente.php" method="POST">
                    <input type="hidden" name="idclientes" value="<?= $cliente['idclientes'] ?>">

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nome Completo</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="nomecliente" class="form-control" maxlength="60" required
                                    value="<?= htmlspecialchars($cliente['nomecliente']) ?>">
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="cpf" class="form-label">CPF:</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="cpf" class="form-control" maxlength="14" required
                                    value="<?= htmlspecialchars($cliente['cpf']) ?>">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Sexo</label>
                            <select name="sexo" id="sexo" class="form-control">
                                <option value="">Selecione...</option>
                                <option value="F" <?= ($cliente['sexo'] == 'F') ? 'selected' : '' ?>>Feminino</option>
                                <option value="M" <?= ($cliente['sexo'] == 'M') ? 'selected' : '' ?>>Masculino</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Telefone:</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" name="telefone" class="form-control" maxlength="14"
                                    value="<?= htmlspecialchars($cliente['telefone']) ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">E-mail</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" maxlength="60"
                                    value="<?= htmlspecialchars($cliente['email']) ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Data de Nascimento</label>
                            <input type="date" name="datanascimento" class="form-control" required
                                value="<?= htmlspecialchars($cliente['datanascimento']) ?>">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Observação</label>
                            <input type="text" name="observacao" class="form-control" maxlength="500"
                                value="<?= htmlspecialchars($cliente['observacao']) ?>">
                        </div>


                        <div class="col-6">
                            <a href="?pg=pglistacliente" class="btn btn-secondary w-100 mt-3">
                                <i class="bi bi-x-circle"></i>
                                Cancelar</a>
                        </div>

                        <div class="col-6">
                            <button type="submit" name="cadCliente" class="btn btn-success w-100 mt-3">
                                <i class="bi bi-plus-circle"></i>
                                Salvar
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- mensagem de editar, tempo--->
    <script>
        //espera a página carregar completamente antes de rodar o código
        document.addEventListener("DOMContentLoaded", function() {
            const alerta = document.getElementById("mensagemSucesso");

            if (alerta) {
                setTimeout(() => {
                    alerta.classList.remove("show");
                    alerta.classList.add("fade");
                    alerta.style.opacity = '0';
                }, 4000);
            }
        });
    </script>
</body>

</html>