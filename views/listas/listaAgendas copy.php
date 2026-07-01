<?php
// impede que qualquer erro ou espaço saia antes do json
ob_start();

include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

// busca os agendamentos
$queryAgendas = "SELECT idagendamentos, clienteagendada, servicoagendado, inicio, fim FROM agendamentos";
$resultadoAgendas = mysqli_query($conexao, $queryAgendas);

var_dump($resultadoAgendas);
$eventos = [];

while ($row = mysqli_fetch_assoc($resultadoAgendas)) {

    $eventos[] = [
        'id'    => $row['idagendamentos'],

        // texto que aparece no evento do calendario
        'title' => $row['clienteagendada'] . ' - ' . $row['servicoagendado'],

        // datetime completo (yyyy-mm-dd hh:mm:ss)
        'start' => $row['inicio'],
        'end'   => $row['fim'],

        'color' => '#3d3d3d',
        'textColor' => '#ffffff',

        'extendedProps' => [
            'cliente' => $row['clienteagendada'],
            'servico' => $row['servicoagendado']
        ]
    ];
}

// limpa qualquer saida anterior
ob_end_clean();

// retorna json puro para o fullcalendar
header('Content-Type: application/json');
echo json_encode($eventos);
exit;
