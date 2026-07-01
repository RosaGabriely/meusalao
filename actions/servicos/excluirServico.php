<?php 
include_once($_SERVER['DOCUMENT_ROOT'] . "/projRosa/config/conexao.php");

if (!isset($_GET['idservicos'])) {
    header("Location: ../../index.php?pg=pglistaservicos");
    exit();
}

$idS = intval($_GET['idS']);
$sql = "DELETE FROM servicos WHERE idservicos = $idS";
$conexao->query($sql);

header("Location: ../../../index.php?pg=pglistaservicos&msg=excluido");
exit;



?>