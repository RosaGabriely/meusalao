<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS da página -->
    <link rel="stylesheet" href="css/agenda.css">
</head>

<body>

    <div class="container py-5">

        <!-- Título -->
        <div class="titulo-agenda text-center">

            <h2>
                <i class="bi bi-calendar2-week-fill text-primary"></i>
                Agendamentos
            </h2>

            <p>
                Gerencie todos os agendamentos do salão.
            </p>

        </div>

        <!-- Cards -->
        <div class="row justify-content-center g-4">

            <!-- Agendar -->
            <div class="col-lg-3 col-md-6">
                <a href="?pg=pgagendar" class="text-decoration-none">

                    <div class="card card-agenda">

                        <div class="card-body text-center">

                            <i class="bi bi-calendar-heart-fill icon-agenda text-danger"></i>

                            <h5>
                                Agendar<br>Horários
                            </h5>

                            <p class="mb-0">
                                Criar novos agendamentos.
                            </p>

                        </div>

                    </div>

                </a>
            </div>

            <!-- Pendentes -->
            <div class="col-lg-3 col-md-6">
                <a href="" class="text-decoration-none">

                    <div class="card card-agenda">

                        <div class="card-body text-center">

                            <i class="bi bi-clock-history icon-agenda text-warning"></i>

                            <h5>
                                Agendamentos<br>Pendentes
                            </h5>

                            <p class="mb-0">
                                Visualizar horários pendentes.
                            </p>

                        </div>

                    </div>

                </a>
            </div>

            <!-- Concluídos -->
            <div class="col-lg-3 col-md-6">
                <a href="" class="text-decoration-none">

                    <div class="card card-agenda">

                        <div class="card-body text-center">

                            <i class="bi bi-check-circle-fill icon-agenda text-success"></i>

                            <h5>
                                Agendamentos<br>Concluídos
                            </h5>

                            <p class="mb-0">
                                Consultar atendimentos finalizados.
                            </p>

                        </div>

                    </div>

                </a>
            </div>

            <!-- Calendário -->
            <div class="col-lg-3 col-md-6">
                <a href="?pg=pgcalendario" class="text-decoration-none">

                    <div class="card card-agenda">

                        <div class="card-body text-center">

                            <i class="bi bi-calendar3 icon-agenda text-primary"></i>

                            <h5>
                                Ver<br>Calendário
                            </h5>

                            <p class="mb-0">
                                Visualizar agenda completa.
                            </p>

                        </div>

                    </div>

                </a>
            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>