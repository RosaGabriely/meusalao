 <?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

// recebendo os dados do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idagendamentos = $_POST['idagendamentos'] ?? '';
    $clienteagendada = $_POST['clienteagendada'];
    $servicoagendado = $_POST['servicoagendado'];
    $statusAgend = 'Agendado';

    // data vinda do clique no calendario
    $data = $_POST['data']; 

    // horarios escolhidos pelo usuario
    $horaInicio = $_POST['inicio']; 
    $horaFim = $_POST['fim'];       

    // junta data + hora para salvar como datetime
    $inicio = $data . ' ' . $horaInicio . ':00';
    $fim    = $data . ' ' . $horaFim . ':00';

    // verifica se é edição ou novo cadastro
    if (!empty($idagendamentos)) {

        // edição
        $sqlA = "UPDATE agendamentos SET
                    clienteagendada = '$clienteagendada',
                    servicoagendado = '$servicoagendado',
                    inicio = '$inicio',
                    fim = '$fim',
                    statusAgend = '$statusAgend'  
                WHERE idagendamentos = $idagendamentos";

    } else {

        // novo cadastro
        $sqlA = "INSERT INTO agendamentos (
                    clienteagendada, servicoagendado, inicio, fim, statusAgend
                ) VALUES (
                    '$clienteagendada', '$servicoagendado', '$inicio', '$fim', '$statusAgend'
                )";
    }

    if (mysqli_query($conexao, $sqlA)) {

        if (empty($idagendamentos)) {
            header("Location: ../../../index.php?pg=pgcalendario&status=novo");
        } else {
            header("Location: ../../../index.php?pg=pgcalendario&status=editado");
        }
        exit;

    } else {
        echo "erro ao salvar: " . mysqli_error($conexao);
    }
}
