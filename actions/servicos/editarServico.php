<?php
include_once("config/conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Serviço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color:#0044B3;">
                <h4 class="mb-0">
                    Editar Serviço
                    <a href="?pg=pglistaservicos" class="btn btn-primary float-end">Lista de Serviço</a>
                </h4>
            </div>

            <div class="card-body">

                <?php
                if (isset($_GET['idservicos'])) {
                    $idC = intval($_GET['idservicos']);
                    $sqlS = "SELECT * FROM servicos WHERE idservicos = $idC";
                    $query = mysqli_query($conexao, $sqlS);

                    if (mysqli_num_rows($query) == 1) {
                        $servico = mysqli_fetch_assoc($query);
                ?>

                        <div class="card-body">
                            <form action="includes/acoes/servicos/salvarServico.php" method="POST">
                                <input type="hidden" name="idservicos" value="<?= $servico['idservicos'] ?>">


                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Categoria</label>
                                        <select name="categoria" id="categoria" class="form-control">
                                            <option value="">Selecione...</option>
                                            <option value="cuidadosCapilares">Cuidados Capilares</option>
                                            <option value="unhas">Unhas</option>
                                            <option value="esteticaCorporal">Estética Corporal</option>
                                            <option value="esteticaFacial">Estética Facial</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="nomeservico" class="form-label">Nome do Serviço:</label>
                                        <input type="text" name="nomeservico" class="form-control" maxlength="60" required
                                            value="<?= htmlspecialchars($servico['nomeservico']) ?>">
                                    </div>


                                    <div class="col-md-6">
                                        <label class="form-label">Profissional</label>
                                        <select name="profissional" id="profissional" class="form-control">
                                            <option value="">Selecione...</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select name="statusS" id="statusS" class="form-control">
                                            <option value="">Selecione...</option>
                                            <option value="ativo">Ativo</option>
                                            <option value="inativo">Inativo</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="valor" class="form-label">Preço:</label>
                                        <input type="number" name="valor" class="form-control"
                                            value="<?= htmlspecialchars($servico['valor']) ?>">
                                    </div>

                                    <div class="col-6">
                                        <a href="?pg=pglistaservico" class="btn btn-secondary w-100 mt-3">Cancelar</a>
                                    </div>

                                    <div class="col-6">
                                        <button type="submit" name="cadServicos" class="btn btn-success w-100 mt-3">Salvar</button>
                                    </div>

                                </div>

                            </form>
                    <?php
                    } else {
                        echo "<div class='alert alert-danger'>Serviço não encontrado</div>";
                    }
                }
                    ?>

                        </div>
            </div>
        </div>
</body>

</html>