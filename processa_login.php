<?php
include 'conecta.php';
session_start();

$err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($conn->real_escape_string($_POST['email']));
    $senha = $_POST['senha'];

    // LOGIN ADMIN
    if ($email === 'admin@gmail.com' && $senha === 'admin123') {
        $_SESSION['is_admin'] = true;
        header("Location: menu_admin.html");
        exit;
    }

    // LOGIN DO USUÁRIO NORMAL
    $sql = "SELECT id_usuario, nome, senha FROM usuario WHERE email = '$email' LIMIT 1";
    $res = $conn->query($sql);

    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();

        if (password_verify($senha, $row['senha'])) {
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['nome'] = $row['nome'];
            header("Location: menu_cliente.html");
            exit;
        }
    }

    // Se falhar, volta para o login.html com erro
    header("Location: login.php?erro=1");
    exit;
}
