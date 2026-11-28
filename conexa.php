<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "gestao_entregas";

// Criando a conexão com o banco de dados
$conexao = new mysqli($servidor, $usuario, $senha, $banco);

// Checando se houve algum erro
if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}

// Configurando o padrão de caracteres para aceitar acentos no banco
$conexao->set_charset("utf8mb4");
?>