<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

if (isset($_GET['excluir'])) {
    $idC = intval($_GET['excluir']);

    $sqlExcluir = "DELETE FROM clientes WHERE idclientes = $idC";
    if ($conexao->query($sqlExcluir)) {
        header("Location: ?pg=pglistacategoria&msg=excluido");
        exit;
    } else {
        echo "Erro ao excluir: " . $conexao->error;
    }
}

//consulta SQL
$sqlCat = "SELECT idcategoria, nomecategoria FROM categoria";
$result = $conexao->query($sqlCat);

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
    <title>Cadastro de Categoria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-8">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-9">
                <div class="card shadow-sm">
                    <div class="card-header text-white" style="background-color:#0044B3;">
                        <h5 class="mb-0">
                            <i class="bi bi-tags-fill me-1"></i>
                            Nova Categoria

                            <a href="?pg=pgcadastrocategoria" class="btn btn-primary float-end ">
                                <i class="bi bi-plus-circle"></i>
                                Novo Cadastro</a>
                        </h5>
                    </div>
                    
                    <div class="card-body">
                        <?php if ($temDados): ?>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Categoria:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>

                                        <tr>
                                            <td><?= $row['idcategoria'] ?></td>
                                            <td><?= htmlspecialchars($row['nomecategoria']) ?></td>
                                            <td>

                                                <a href="?pg=pgeditarcategoria&idcategoria=<?= $row['idcategoria'] ?>" class="btn btn-success btn-sm">
                                                    <i class="bi bi-highlighter"></i>
                                                    Editar</a>
                                                <a href="?pg=pglistacategoria&excluir=<?= $row['idcategoria'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir?');">
                                                    <i class="bi bi-trash3"></i>
                                                    Excluir

                                                </a>

                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-warning text-center">
                                Nenhuma Categoria cadastrada.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
</body>

</html>