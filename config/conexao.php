<?php
//dados de conexão
$host = "localhost";
$user = "root";
$password = "root";
$dbname = "dbsalaorosa";

//cria a conexão
if ( $conexao = mysqli_connect($host, $user, $password, $dbname) ) {
    // echo "Conectado";
} else 
    echo "Erro!";

?>







