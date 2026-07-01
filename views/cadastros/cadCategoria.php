<?php
//para edição
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

//array que vai armazenar os dados do serviço, caso seja feita a edição
$categoria = [
    'idcategoria' => '',
    'nomecategoria' => ''
];

//verificar se o id foi passado pela url, ex: cadServiços.php?idpk=5).
if (isset($_GET['idcategoria'])) {
    $idCat = intval($_GET['idcategoria']);
    $sqlCat = "SELECT * FROM categoria WHERE idcategoria = $idCat";

    //executa o sql no bd
    $result = $conexao->query($sqlCat);

    //verifica se a consulta funcionou resul é verdadeiro, e se encontrou 1 registro
    if ($result && $result->num_rows === 1) {

        //se encontrou a pessoa, salva os dados no array cliente
        $categoria = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>Categoria não encontrado!</div>";
    }
}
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

    <body class="bg-light">
        <div class="container mt-8">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-9">
                    <div class="card shadow-sm">
                        <div class="card-header text-white" style="background-color:#0044B3;">
                            <h5 class="mb-0">
                                <i class="bi bi-tags-fill me-1"></i>
                                Nova Categoria
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="includes/acoes/categoria/salvarCategoria.php" method="POST">
                                <input type="hidden" name="idcategoria" value="<?= $categoria['idcategoria'] ?>">

                                <div class="mb-3">
                                    <label for="nomecategoria" class="form-label">Categoria:</label>
                                    <input type="text" name="nomecategoria" class="form-control" maxlength="60" required placeholder="Ex: Estética, Beleza, Cabelo..."
                                        value="<?= htmlspecialchars($categoria['nomecategoria']) ?>">
                                </div>

                                <div class="d-flex justify-content-end gap-2">
                                    <a href="?pg=pglistacategoria" class="btn btn-outline-secondary btn-sm">Cancelar</a>

                                    <button type="submit" name="cadCategoria" class="btn btn-success btn-sm">Salvar </button>
                                </div>
                        </div>

                        </form>

                    </div>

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