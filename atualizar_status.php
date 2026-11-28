<?php
session_start();
require 'conexa.php';

if (!isset($_SESSION['logado'])) {
    header("Location: index.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = $_POST['id'];
    
    // Atualiza o banco, mudando de "Falta Entregar" para "Entregue"
    $sql = "UPDATE entregas SET status_entrega = 'Entregue' WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Volta para o painel automaticamente
header("Location: painel.php");
exit;
?>