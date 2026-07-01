<?php
include_once("../../../config/conexao.php");


//recebendo os dados do formulário de clientes
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idprofissionais = $_POST['idprofissionais'] ?? ''; // se estiver vazio, será cadastro novo
    $nomeprof = $_POST['nomeprof'];
    $cnpjcpf = $_POST['cnpjcpf'];
    $telefoneprof = $_POST['telefoneprof'];
    $emailprof = $_POST['emailprof'];
    $datanascimentoprof = $_POST['datanascimentoprof'];
    $sexoprof = $_POST['sexoprof'];
    $observacaoprof = $_POST['observacaoprof'];
    $experiencia = $_POST['experiencia'];
    $especialidade = $_POST['especialidade'];

    //verifica se é edição ou novo cadastro
    if (!empty($idprofissionais)) {
        //edição
        $sqlP = "UPDATE profissionais SET
            nomeprof = '$nomeprof',
            cnpjcpf = '$cnpjcpf',
            telefoneprof = '$telefoneprof',
            emailprof = '$emailprof',
            datanascimentoprof = '$datanascimentoprof',
            sexoprof = '$sexoprof',
            observacaoprof = '$observacaoprof',
            experiencia = '$experiencia',
            especialidade = '$especialidade'
        WHERE idprofissionais = $idprofissionais";
    } else {
        //novo cadastro
        $sqlP = "INSERT INTO profissionais (
            nomeprof, cnpjcpf, telefoneprof, emailprof, datanascimentoprof, sexoprof, observacaoprof, 
            experiencia, especialidade
    ) VALUES (
            '$nomeprof', '$cnpjcpf', '$telefoneprof', '$emailprof', '$datanascimentoprof', '$sexoprof', '$observacaoprof', 
            '$experiencia', '$especialidade'
        )";
    }

    if (mysqli_query($conexao, $sqlP)) {
        if(!$idprofissionais) {
            $idprofissionais = mysqli_insert_id($conexao);
            header("Location: ../../../index.php?pg=pglistaprofissional&status=novo");
        } else {
            header("Location: ../../../index.php?pg=pglistaprofissional&status=editado");
        }
        exit;
    } else {
        echo "Erro ao salvar: " . mysqli_error($conexao);
    }
}
