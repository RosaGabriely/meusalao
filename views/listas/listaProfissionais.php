<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

if (isset($_GET['excluir'])) {
    $idP = intval($_GET['excluir']);

    $sqlExcluir = "DELETE FROM profissionais WHERE idprofissionais = $idP";
    if ($conexao->query($sqlExcluir)) {
        header("Location: ?pg=pglistaprofissional&msg=excluido");
        exit;
    } else {
        echo "Erro ao excluir: " . $conexao->error;
    }
}

//consulta SQL
$sql = "SELECT idprofissionais, nomeprof, cnpjcpf, telefoneprof, emailprof, datanascimentoprof, sexoprof, 
observacaoprof, experiencia, especialidade FROM profissionais";
$result = $conexao->query($sql);

//verifica erro na consulta
if (!$result) {
    die("Erro na consulta: " . $conexao->error);
}

$temDados = $result->num_rows > 0;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Profissioanais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color: #000000;">
                <h4 class="mb-0">Lista de Profissionais
                    <a href="?pg=pgcadastroprofissional" class="btn btn-primary float-end" style="background-color: #14213d;">
                        <i class="bi bi-plus-circle"></i>
                        Cadastrar Profissional</a>
                </h4>
            </div>
            <div class="card-body">
                <?php if ($temDados): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome:</th>
                                <th>E-mail:</th>
                                <th>CPF:</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>

                                <tr>
                                    <td><?= $row['idprofissionais'] ?></td>
                                    <td><?= htmlspecialchars($row['nomeprof']) ?></td>
                                    <td><?= htmlspecialchars($row['telefoneprof']) ?></td>
                                    <td><?= htmlspecialchars($row['cnpjcpf']) ?></td>
                                    <td>

                                        <a href="?pg=pgeditarprofissional&idprofissionais=<?= $row['idprofissionais'] ?>" class="btn btn-success btn-sm">
                                            <i class="bi bi-highlighter"></i>
                                            Editar</a>
                                        <a href="?pg=pglistaprofissional&excluir=<?= $row['idprofissionais'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir?');">
                                            <i class="bi bi-trash3"></i>
                                            Excluir</a>

                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        Nenhuma pessoa cadastrada.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </div>
</body>