<?php
include_once("config/conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color:#0044B3;">
                <h4 class="mb-0">
                    Editar Cliente
                    <a href="?pg=pglistacliente" class="btn btn-primary float-end">Lista de Clientes</a>
                </h4>
            </div>

            <div class="card-body">

                <?php
                if (isset($_GET['idclientes'])) {
                    $idC = intval($_GET['idclientes']);
                    $sqlC = "SELECT * FROM clientes WHERE idclientes = $idC";
                    $query = mysqli_query($conexao, $sqlC);

                    if (mysqli_num_rows($query) == 1) {
                        $usuario = mysqli_fetch_assoc($query);
                ?>

                        <form action="includes/acoes/clientes/salvarCliente.php" method="POST">
                            <input type="hidden" name="idclientes" value="<?= $usuario['idclientes'] ?>">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label>Nome Completo</label>
                                    <input type="text" name="nomecliente" class="form-control"
                                        value="<?= $usuario['nomecliente'] ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label>CPF</label>
                                    <input type="text" name="cpf" class="form-control"
                                        value="<?= $usuario['cpf'] ?>" required>
                                </div>

                                <div class="col-md-2">
                                    <label>Sexo</label>
                                    <select name="sexo" class="form-control">
                                        <option value="F" <?= ($usuario['sexo'] == 'F') ? 'selected' : '' ?>>Feminino</option>
                                        <option value="M" <?= ($usuario['sexo'] == 'M') ? 'selected' : '' ?>>Masculino</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>Telefone</label>
                                    <input type="text" name="telefone" class="form-control"
                                        value="<?= $usuario['telefone'] ?>">
                                </div>

                                <div class="col-md-4">
                                    <label>E-mail</label>
                                    <input type="email" name="email" class="form-control"
                                        value="<?= $usuario['email'] ?>">
                                </div>

                                <div class="col-md-4">
                                    <label>Data de Nascimento</label>
                                    <input type="date" name="datanascimento" class="form-control"
                                        value="<?= $usuario['datanascimento'] ?>">
                                </div>

                                <div class="col-12">
                                    <label>Observação</label>
                                    <input type="text" name="observacao" class="form-control"
                                        value="<?= $usuario['observacao'] ?>">
                                </div>

                                <div class="col-6">
                                    <a href="?pg=pglistacliente" class="btn btn-secondary w-100 mt-3">Cancelar</a>
                                </div>

                                <div class="col-6">
                                    <button type="submit" name="editarCliente" class="btn btn-success w-100 mt-3">Salvar</button>
                                </div>

                            </div>
                        </form>

                <?php
                    } else {
                        echo "<div class='alert alert-danger'>Cliente não encontrado</div>";
                    }
                }
                ?>

            </div>
        </div>
    </div>
</body>

</html>