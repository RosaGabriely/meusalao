<?php
//para edição
include_once("config/conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Edição de Profissional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color: #121212;">
                <h4 class="mb-0">Editar Profissional
                    <a href="?pg=pglistaprofissional" class="btn btn-primary float-end">Lista de Profissional</a>
                </h4>
            </div>

            <div class="card-body">

                <?php
                if (isset($_GET['idprofissionais'])) {
                    $idP = intval($_GET['idprofissionais']);
                    $sqlP = "SELECT * FROM profissionais WHERE idprofissionais = $idP";
                    $query = mysqli_query($conexao, $sqlP);

                    if (mysqli_num_rows($query) == 1) {
                        $profissional = mysqli_fetch_assoc($query);
                ?>

                        <form action="includes/acoes/profissional/salvarProfissional.php" method="POST">
                            <input type="hidden" name="idprofissionais" value="<?= $profissional['idprofissionais'] ?>">

                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label for="nomeprof" class="form-label">Nome Completo:</label>
                                    <input type="text" name="nomeprof" class="form-control" maxlength="60" required
                                        value="<?= htmlspecialchars($profissional['nomeprof']) ?>">
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="cnpjcpf" class="form-label">CNPJ/CPF:</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="text" name="cnpjcpf" class="form-control" maxlength="14" required
                                            value="<?= htmlspecialchars($profissional['cnpjcpf']) ?>">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Telefone:</label>
                                    <input type="text" name="telefoneprof" class="form-control" maxlength="14"
                                        value="<?= htmlspecialchars($profissional['telefoneprof']) ?>">
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label">E-mail</label>
                                    <input type="email" name="emailprof" class="form-control" maxlength="60"
                                        value="<?= htmlspecialchars($profissional['emailprof']) ?>">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Data de Nascimento</label>
                                    <input type="date" name="datanascimentoprof" class="form-control" required
                                        value="<?= htmlspecialchars($profissional['datanascimentoprof']) ?>">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Sexo</label>
                                    <select name="sexoprof" id="sexoprof" class="form-control">
                                        <option value="">Selecione...</option>
                                        <option value="F" <?= ($profissional['sexoprof'] == 'F') ? 'selected' : '' ?>>Feminino</option>
                                        <option value="M" <?= ($profissional['sexoprof'] == 'M') ? 'selected' : '' ?>>Masculino</option>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Especialidade</label>
                                    <select name="especialidade" id="especialidade" class="form-control">
                                        <option value="">Selecione...</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Observação</label>
                                    <input type="text" name="observacaoprof" class="form-control" maxlength="500"
                                        value="<?= htmlspecialchars($profissional['observacaoprof']) ?>">
                                </div>

                                <div class="col-6">
                                    <a href="?pg=pglistaprofissional" class="btn btn-secondary w-100 mt-3">Cancelar</a>
                                </div>

                                <div class="col-6">
                                    <button type="submit" name="editarProfissional" class="btn btn-success w-100 mt-3">Salvar</button>
                                </div>

                            </div>
                        </form>
                <?php
                    } else {
                        echo "<div class='alert alert-danger'>Profissional não encontrado</div>";
                    }
                }
                ?>

            </div>
        </div>
    </div>
</body>

</html>