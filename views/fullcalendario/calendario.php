<?php
//para edição
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

//busca os serviços para o select Serviços:
$query_servicos = "SELECT nomeservico FROM servicos ORDER BY nomeservico ASC";
$result_servicos = mysqli_query($conexao, $query_servicos);

//busca os clientes para select Clientes
$query_clientes = "SELECT nomecliente FROM clientes ORDER BY nomecliente ASC";
$result_clientes = mysqli_query($conexao, $query_clientes);

//array que vai armazenar os dados do cliente, caso seja feita a edição
$agendamentosH = [
    'idagendamentos' => '',
    'clienteagendada' => '',
    'servicoagendado' => '',
    'inicio' => '',
    'fim' => '',
    'statusAgend' => ''
];


//verificar se o id foi passado pela url, ex: cadCliente.php?idpk=5).
if (isset($_GET['idagendamentos'])) {
    $idAg = intval($_GET['idagendamentos']);
    $sql = "SELECT * FROM agendamentos WHERE idagendamentos = $idAg";

    //executa o sql no bd
    $result = $conexao->query($sql);

    //verifica se a consulta funcionou resul é verdadeiro, e se encontrou 1 registro
    if ($result && $result->num_rows === 1) {

        //se encontrou a pessoa, salva os dados no array cliente
        $agendamentosH = $result->fetch_assoc();
    } else {
        echo "<div class='alert alert-danger'>Profissional não encontrada!</div>";
    }
}
?>

<div class="container-fluid mt-4">
    <div class="card shadow">
        <div class="card-body">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="cadastrarModal" tabindex="-1" aria-labelledby="cadastrarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="cadastrarModalLabel">Marcar Horário:</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="includes/acoes/agendamentos/salvarAgendamento.php" method="POST">
                    <input type="hidden" name="idagendamentos" id="idagendamentos">
                    <input type="hidden" name="data" id="data_cad">

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Cliente</label>
                        <select name="clienteagendada" id="cliente_select" class="form-control" required>
                            <option value="Selecione o cliente..."></option>
                            <?php
                            if ($result_clientes && $result_clientes->num_rows > 0) {
                                while ($cliente = $result_clientes->fetch_assoc()) {
                                    
                                    // Mantém selecionado se vier via GET/Edição PHP
                                    $selected = ($agendamentosH['clienteagendada'] == $cliente['nomecliente']) ? "selected" : "";
                                    echo "<option value='" . htmlspecialchars($cliente['nomecliente']) . "' $selected>" . htmlspecialchars($cliente['nomecliente']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

            <div class="mb-3">
                <label class="form-label font-weight-bold">Serviço</label>
                <select name="servicoagendado" id="servico_select" class="form-control" required>
                    <option value="Selecione um serviço..."></option>
                    <?php
                    while ($row_servico = mysqli_fetch_assoc($result_servicos)) {
                        echo "<option value='" . $row_servico['nomeservico'] . "'>" . $row_servico['nomeservico'] . "</option>";
                        // value="<?= htmlspecialchars($agendamentosH['servicoagendado'])
                    }
                    ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Horário de Início</label>
                    <input type="time" id="inicio_cad" name="inicio" class="form-control" required
                        value="<?= htmlspecialchars($agendamentosH['inicio']) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Previsão de Fim</label>
                    <input type="time" id="fim_cad" name="fim" class="form-control" required
                        value="<?= htmlspecialchars($agendamentosH['fim']) ?>">
                </div>
            </div>

            <div class="modal-footer px-0 pb-0 mt-3">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="submit" class="btn btn-dark">Confirmar Agendamento</button>
            </div>

            </form>
        </div>
    </div>
</div>
</div>

<!-- MODAL DE VISUALIZAR -->
<div class="modal fade" id="visualizarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Detalhes do Agendamento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Vai escrver o nome do ID quando clicar no calendário -->
                <span id="visualizar_id" style="display: none;"></span>
                <p><strong>Cliente:</strong> <span id="clienteagendada"></span></p>
                <p><strong>Serviço:</strong> <span id="servicoagendado"></span></p>
                <p><strong>Inicio: </strong> <span id="inicio"></span></p>
                <p><strong>Fim:</strong> <span id="fim"></span></p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" onclick="cancelarAgendamento()">Cancelar Horário</button>
                <button type="button" class="btn btn-warning" onclick="irParaEdicao()">Editar/Reagendar</button>
                <button type="button" class="btn btn-success" onclick="concluirAgendamento()">Confirmar Horário</button>
            </div>

        </div>

    </div>
</div>
