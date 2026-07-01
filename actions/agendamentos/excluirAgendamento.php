<?php
session_start();

// 1. Inclui a sua conexão (que usa mysqli_connect)
include_once("../../../config/conexao.php"); 

// 2. Recebe o ID
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

// 3. Verifica se o ID existe
if (!empty($id)) {
    // No MySQLi, para segurança, usamos prepared statements assim:
    $query_excluir = "DELETE FROM agendamentos WHERE idagendamentos = ?";
    
    // Preparamos a execução usando a variável $conexao que está no seu arquivo de dados
    if ($stmt = mysqli_prepare($conexao, $query_excluir)) {
        
        // "i" significa que o ID é um número Inteiro
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['msg'] = "<div class='alert alert-success shadow'>Agendamento excluído com sucesso!</div>";
            header("Location: /projRosa/index.php?pg=pgcalendario");
            exit();
        } else {
            $_SESSION['msg'] = "<div class='alert alert-danger'>Erro ao excluir no banco de dados.</div>";
            header("Location: /projRosa/index.php?pg=pgcalendario");
            exit();
        }
        
        // Fecha a declaração
        mysqli_stmt_close($stmt);
    } else {
        echo "Erro na preparação da consulta: " . mysqli_error($conexao);
    }
} else {
    header("Location: ../../../public/fullcalendario/calendario.php");
    exit();
}