<?php
//para edição
include_once(__DIR__ . "/../../config/conexao.php");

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

<div class="container-fluid px-4 py-4">

    <div class="row justify-content-center">

        <div class="col-12 col-xl-12">

            <div class="card border-0 shadow-xl rounded-4 overflow-hidden">

                <!-- HEADER -->
                <div class="card-header text-white p-4"
                     style="background: linear-gradient(135deg,#1e293b,#4f46e5);">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <h3 class="mb-0 fw-bold">Cadastro de Clientes</h3>
                            <small class="opacity-75">Painel de gerenciamento de clientes</small>
                        </div>

                        <a href="?pg=pglistacliente"
                           class="btn btn-light btn-sm px-3 py-2 rounded-3">
                            <i class="bi bi-list"></i> Lista
                        </a>

                    </div>
                </div>

                <!-- BODY -->
                <div class="card-body p-5">

                    <form action="actions/clientes/salvarCliente.php" method="POST">

                        <input type="hidden" name="idclientes" value="<?= $cliente['idclientes'] ?>">

                        <div class="row g-4">

                            <!-- NOME -->
                            <div class="col-md-6">
                                <label class="form-label">Nome completo</label>
                                <input type="text" name="nomecliente"
                                       class="form-control form-big"
                                       value="<?= htmlspecialchars($cliente['nomecliente']) ?>">
                            </div>

                            <!-- CPF -->
                            <div class="col-md-3">
                                <label class="form-label">CPF</label>
                                <input type="text" name="cpf"
                                       class="form-control form-big"
                                       value="<?= htmlspecialchars($cliente['cpf']) ?>">
                            </div>

                            <!-- SEXO -->
                            <div class="col-md-3">
                                <label class="form-label">Sexo</label>
                                <select name="sexo" class="form-control form-big">
                                    <option value="">Selecione</option>
                                    <option value="F" <?= ($cliente['sexo']=='F')?'selected':'' ?>>Feminino</option>
                                    <option value="M" <?= ($cliente['sexo']=='M')?'selected':'' ?>>Masculino</option>
                                </select>
                            </div>

                            <!-- TELEFONE -->
                            <div class="col-md-4">
                                <label class="form-label">Telefone</label>
                                <input type="text" name="telefone"
                                       class="form-control form-big"
                                       value="<?= htmlspecialchars($cliente['telefone']) ?>">
                            </div>

                            <!-- EMAIL -->
                            <div class="col-md-4">
                                <label class="form-label">E-mail</label>
                                <input type="email" name="email"
                                       class="form-control form-big"
                                       value="<?= htmlspecialchars($cliente['email']) ?>">
                            </div>

                            <!-- DATA -->
                            <div class="col-md-4">
                                <label class="form-label">Data nascimento</label>
                                <input type="date" name="datanascimento"
                                       class="form-control form-big"
                                       value="<?= htmlspecialchars($cliente['datanascimento']) ?>">
                            </div>

                            <!-- OBS -->
                            <div class="col-12">
                                <label class="form-label">Observação</label>
                                <input type="text" name="observacao"
                                       class="form-control form-big"
                                       value="<?= htmlspecialchars($cliente['observacao']) ?>">
                            </div>

                            <!-- BOTÕES -->
                            <div class="col-6">
                                <a href="?pg=pglistacliente"
                                   class="btn btn-outline-secondary w-100 py-3 rounded-3">
                                    Cancelar
                                </a>
                            </div>

                            <div class="col-6">
                                <button class="btn btn-primary w-100 py-3 rounded-3 btn-save">
                                    Salvar Cliente
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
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