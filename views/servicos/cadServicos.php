<?php
//para edição
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

//array que vai armazenar os dados do serviço, caso seja feita a edição
$servico = [
    'idservicos' => '',
    'categoria' => '',
    'nomeservico' => '',
    'profissional' => '',
    'statusS' => '',
    'valor' => ''
];

//verificar se o id foi passado pela url, ex: cadServiços.php?idpk=5).
if (isset($_GET['idservicos'])) {
    $idS = intval($_GET['idservicos']);
    $sqlS = "SELECT * FROM servicos WHERE idservicos = $idS";

    //executa o sql no bd
    $result = $conexao->query($sqlS);

    //verifica se a consulta funcionou resul é verdadeiro, e se encontrou 1 registro
    if ($result && $result->num_rows === 1) {

        //se encontrou a pessoa, salva os dados no array cliente
        $sevicos = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>Serviço não encontrado!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Serviços</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color: #0044B3" ;>
                <h4 class="mb-0">Cadastro de Serviços
                    <a href="?pg=pglistaservicos" class="btn btn-primary float-end">Lista de Serviços</a>
                </h4>
            </div>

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
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <select name="profissional" id="profissional" class="form-control">
                                    <option value="">Selecione...</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-toggles"></i></span>
                            <select name="statusS" id="statusS" class="form-control">
                                <option value="">Selecione...</option>
                                <option value="ativo">Ativo</option>
                                <option value="inativo">Inativo</option>
                            </select>
                        </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="valor" class="form-label">Preço:</label>
                            <div class="input-group">
                                <span class="input-group-text"><img width="20" height="20" src="https://img.icons8.com/ios/50/money-bag.png" alt="money-bag"/></span>
                            <input type="number" name="valor" class="form-control"
                                value="<?= htmlspecialchars($servico['valor']) ?>">
                        </div>
                        </div>

                        <div class="col-6">
                            <a href="?pg=pglistaservicos" class="btn btn-secondary w-100 mt-3">Cancelar</a>
                        </div>

                        <div class="col-6">
                            <button type="submit" name="cadServicos" class="btn btn-success w-100 mt-3">Salvar</button>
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