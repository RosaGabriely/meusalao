<?php
ob_start();

include_once(__DIR__ . "/../../config/conexao.php");

$queryAgendas = "SELECT idagendamentos, clienteagendada, servicoagendado, inicio, fim, statusAgend FROM agendamentos";
$resultadoAgendas = mysqli_query($conexao, $queryAgendas);

$eventos = [];

while ($row = mysqli_fetch_assoc($resultadoAgendas)) {

    // 🎨 COR POR STATUS (estilo Google Calendar)
    $cor = match($row['statusAgend']) {
        'Agendado' => '#3b82f6',     // azul
        'Concluído' => '#10b981',    // verde
        'Cancelado' => '#ef4444',    // vermelho
        'Reagendado' => '#f59e0b',   // amarelo
        default => '#6366f1'
    };

    $eventos[] = [
        'id'    => $row['idagendamentos'],

        // título limpo
        'title' => $row['clienteagendada'] . ' - ' . $row['servicoagendado'],

        'start' => $row['inicio'],
        'end'   => $row['fim'],

        // 🎯 ESTILO GOOGLE CALENDAR
        'color' => $cor,
        'textColor' => '#ffffff',

        // dados extras
        'extendedProps' => [
            'cliente' => $row['clienteagendada'],
            'servico' => $row['servicoagendado'],
            'status'  => $row['statusAgend']
        ]
    ];
}

ob_end_clean();

header('Content-Type: application/json');
echo json_encode($eventos);
exit;