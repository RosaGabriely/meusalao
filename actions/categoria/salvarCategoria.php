<?php
include_once("../../../config/conexao.php");

//recebendo os dados do formulário de clientes
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idcategoria = $_POST['idcategoria'] ?? '';
    $nomecategoria =  $_POST['nomecategoria'];

    //verifica se é edição ou novo cadastro
    if (!empty($idcategoria)) {
        //edição
        $sqlCat = "UPDATE categoria SET
        nomecategoria = '$nomecategoria'
        WHERE idcategoria = $idcategoria";
    } else {
        //novo cadastro
        $sqlCat = "INSERT INTO categoria (
            nomecategoria
    ) VALUES (
            '$nomecategoria'
        )";
    }

    if (mysqli_query($conexao, $sqlCat)) {
        if (!$idcategoria) {
            $idcategoria = mysqli_insert_id($conexao);
            header("Location: ../../../index.php?pg=pglistacategoria&status=novo");
        } else {
            header("Location: ../../../index.php?pg=pglistacategoria%status=editado");
        }
        exit;
    } else {
        echo "Erro ao salvar: " . mysqli_error($conexao);
    }
}
