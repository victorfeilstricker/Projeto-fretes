<?php
session_start();
require 'conexa.php'; // Puxa o arquivo de conexão que acabamos de criar

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $celular = $_POST['celular'];
    $senha = $_POST['senha'];

    // Prepara a consulta para evitar SQL Injection
    $stmt = $conexao->prepare("SELECT id FROM usuarios WHERE celular = ? AND senha = ?");
    $stmt->bind_param("ss", $celular, $senha);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        // Login correto: inicia a sessão e manda pro painel
        $_SESSION['logado'] = true;
        $_SESSION['celular'] = $celular;
        header("Location: painel.php"); 
        exit;
    } else {
        // Login incorreto: volta pro index com erro
        echo "<script>alert('Celular ou senha incorretos!'); window.location.href='index.html';</script>";
    }
    $stmt->close();
}
$conexao->close();
?>