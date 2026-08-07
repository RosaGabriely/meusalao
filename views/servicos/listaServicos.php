<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

if (isset($_GET['excluir'])) {
    $idS = intval($_GET['excluir']);

    $sqlExcluir = "DELETE FROM servicos WHERE idprofissionais = $idS";
    if ($conexao->query($sqlExcluir)) {
        header("Location: ?pg=pglistaservicos&msg=excluido");
        exit;
    } else {
        echo "Erro ao excluir: " . $conexao->error;
    }
}

//consulta SQL
$sql = "SELECT idservicos, nomeservico, categoria, profissional, statusS, valor FROM servicos";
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
    <title>Lista de Serviços</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color: #0044B3;">
                <h4 class="mb-0">Lista de Serviços
                    <a href="?pg=pgcadastroprofissional" class="btn btn-primary float-end">Cadastrar Serviços</a>
                </h4>
            </div>
            <div class="card-body">
                <?php if ($temDados): ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Profissional:</th>
                                <th>Valor:</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>

                                <tr>
                                    <td><?= $row['idservicos'] ?></td>
                                    <td><?= htmlspecialchars($row['nomeservico']) ?></td>
                                    <td><?= htmlspecialchars($row['profissional']) ?></td>
                                    <td><?= htmlspecialchars($row['valor']) ?></td>
                                    <td>
        
                                        <a href="?pg=pgeditarservicos&idservicos=<?= $row['idservicos'] ?>" class="btn btn-success btn-sm">Editar</a>
                                        <a href="?pg=pglistaservicos&excluir=<?= $row['idservicos'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir?');">Excluir</a>
                                        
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