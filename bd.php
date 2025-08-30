<?php
    $servidor = "localhost";
    $usuario = "root";
    $senha = "root";
    $banco = "saep_db";

    //mysqli - Conexão aplicativo e um banco mysql
    $conexao = new mysqli($servidor, $usuario, $senha, $banco,);

    //Verificação de eero de conexão

    if ($conexao->connect_error) {
        die("Falha na conexão: ". $conexao->connect_error);
    }

    $conexao ->set_charset("utf8");
?>