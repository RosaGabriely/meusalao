<?php
include_once("../../config/conexao.php");

//recebendo os dados do formulário de clientes
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idservicos = $_POST['idservicos'] ?? '';
    $nomeservico =  $_POST['nomeservico'];
    $categoria = $_POST['categoria'];
    $profissional = $_POST['profissional'];
    $statusS = $_POST['status'];
    $valor = $_POST['valor'];

    //verifica se é edição ou novo cadastro
    if (!empty($idservicos)) {
        //edição
        $sql = "UPDATE servicos SET
                $nomeservico = 'nomeservico',
                $categoria = 'categoria';
                $profissional = 'profissional',
                $statusS = 'status',
                $valor = 'valor'
        WHERE idservicos = $idservicos";
    } else {
        //novo cadastro
        $sql = "INSERT INTO servicos (
            nomeservico, categoria, profissional, statusS, valor
    ) VALUES (
            '$nomeservico', '$categoria', '$profissional', '$statusS', '$valor')
        )";
    }

    if (mysqli_query($conexao, $sql)) {
        if(!$idservicos) {
            $idservicos = mysqli_insert_id($conexao);
            header("Location: ../../index.php?pg=pglistaservicos&status=novo");
        } else {
            header("Location: ../../index.php?pg=pglistaservicos%status=editado");
        }
        exit;
    } else {
        echo "Erro ao salvar: " . mysqli_error($conexao);
    }
}
