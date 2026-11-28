<?php
session_start();
require 'conexa.php'; // Conecta ao banco de dados

// Proteção extra: só deixa salvar se estiver logado
if (!isset($_SESSION['logado'])) {
    header("Location: index.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recebendo os dados do formulário
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone_contato'];
    $endereco = $_POST['endereco'];
    $municipio = $_POST['municipio'];
    $preco = !empty($_POST['preco']) ? $_POST['preco'] : 0.00; // Se estiver vazio, salva como zero
    $pagamento = $_POST['pagamento'];
    $residencia = $_POST['residencia'];
    $ligar = $_POST['ligar'];
    $itens = $_POST['itens'];
    $observacao = $_POST['observacao'];

    // Preparando o comando SQL para inserir no banco
    $sql = "INSERT INTO entregas (nome_cliente, telefone_contato, endereco, municipio, preco, meio_pagamento, tipo_residencia, ligar_antes, itens_entrega, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conexao->prepare($sql);
    // O "ssssdsssss" indica o tipo dos dados (s = string/texto, d = double/decimal)
    $stmt->bind_param("ssssdsssss", $nome, $telefone, $endereco, $municipio, $preco, $pagamento, $residencia, $ligar, $itens, $observacao);

    if ($stmt->execute()) {
        echo "<script>alert('Entrega cadastrada com sucesso!'); window.location.href='painel.php';</script>";
    } else {
        echo "<script>alert('Erro ao cadastrar entrega.'); window.location.href='painel.php';</script>";
    }

    $stmt->close();
    $conexao->close();
}
?>