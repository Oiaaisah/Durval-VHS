<?php
session_start();
include 'conecta.php';

// Se não estiver logado, volta para o login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Recebe dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

// Prepared statement correto
$sql = "UPDATE usuario SET 
            nome = ?, 
            email = ?, 
            telefone = ?
        WHERE id_usuario = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $nome, $email, $telefone, $id_usuario);

if ($stmt->execute()) {
    header("Location: perfilsalvo.html");
    exit();
} else {
    echo "Erro ao atualizar: " . $stmt->error;
}

$stmt->close();

$conn->close();


?>


