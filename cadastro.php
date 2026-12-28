<?php
include 'conecta.php';
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
$perfil = $_POST['perfil'];


$sql = "INSERT INTO usuario (nome, email, telefone, senha, perfil) 
        VALUES ('$nome', '$email', '$telefone', '$senha', '$perfil' )";

if ($conn->query($sql) === TRUE) {
    header("Location: login.php");
    exit; // sempre importante após redirecionar!
} else {
    echo "Erro: " . $conn->error;
}
$conn->close();
?>
