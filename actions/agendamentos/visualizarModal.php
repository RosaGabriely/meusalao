<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/includes/acoes/agendamentos/visualizarModal.php");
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
                        <input type="text" name="clienteagendada" class="form-control" placeholder="Digite o nome da cliente" required
                        value="<?= htmlspecialchars($agendamentosH['clienteagendada']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Serviço</label>
                        <input type="text" name="servicoagendado" class="form-control" placeholder="Ex: Progressiva, Corte, Unha..." required
                        value="<?= htmlspecialchars($agendamentosH['servicoagendado']) ?>">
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
                        <button id="btneditarHorario" class="btn btn-primary">Editar</button>
                        <button id="btncancelarHorario" class="btn btn-primary">Cancelar</button>
                        <button id="btn btn-secondary" class="btn btn-primary">Fechar</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>