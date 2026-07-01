<?php
include_once("../../../config/conexao.php");

//recebendo os dados do formulário de clientes
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idclientes = $_POST['idclientes'] ?? ''; // se estiver vazio, será cadastro novo
    $nomecliente = $_POST['nomecliente'];
    $cpf = $_POST['cpf'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $datanascimento = $_POST['datanascimento'];
    $sexo = $_POST['sexo'];
    $observacao = $_POST['observacao'];

    //verifica se é edição ou novo cadastro
    if (!empty($idclientes)) {
        //edição
        $sqlC = "UPDATE clientes SET
                nomecliente = '$nomecliente',
                cpf = '$cpf',
                telefone = '$telefone',
                email = '$email',
                datanascimento = '$datanascimento',
                sexo = '$sexo',
                observacao = '$observacao'
        WHERE idclientes = $idclientes";
    } else {
        //novo cadastro
        $sqlC = "INSERT INTO clientes (
        nomecliente, cpf, telefone, email, datanascimento, sexo, observacao
    ) VALUES (
        '$nomecliente', '$cpf', '$telefone', '$email', '$datanascimento', '$sexo', '$observacao' 
    )";
    }

    if (mysqli_query($conexao, $sqlC)) {
        if (!$idclientes) {
            $idclientes = mysqli_insert_id($conexao);
            header("Location: ../../../index.php?pg=pglistacliente&status=novo");
        } else {
            header("Location: ../../../index.php?pg=pglistacliente&status=editado");
        }
        exit;
    } else {
        echo "Erro ao salvar: " . mysqli_error($conexao);
    }
}
