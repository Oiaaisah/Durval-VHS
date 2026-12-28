<?php
session_start();
include 'conecta.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id_usuario'];

$sql = "SELECT nome, email, telefone FROM usuario WHERE id_usuario = $id";
$result = $conn->query($sql);
$cliente = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Editar Perfil</title>
<link rel="shortcut icon" href="VHS.png">

<style>
    :root {
        --bg1: #0b0f1a;
        --bg2: #131a2c;
        --card: #1e273d;
        --text: #f5f6fa;
        --accent: #b76df5;
    }

    body {
        margin: 0;
        font-family: "Segoe UI", sans-serif;
        background: var(--bg1);
        color: var(--text);
    }

    /* Cabeçalho */
    header {
        background: var(--bg2);
        padding: 15px 25px;
        font-size: 1.4rem;
        text-align: center;
        border-bottom: 1px solid #28324a;
        letter-spacing: 2px;
        position: relative;
    }

    /* Botão voltar */
    .voltar-btn {
        position: absolute;
        left: 25px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: 2px solid var(--accent);
        color: var(--accent);
        padding: 8px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: 0.25s;
    }

    .voltar-btn:hover {
        background: var(--accent);
        color: #12061b;
        box-shadow: 0 0 12px rgba(183, 109, 245, 0.5);
        transform: translateY(-50%) translateX(-3px);
    }

    /* Container */
    .container {
        max-width: 480px;
        margin: 50px auto;
        background: var(--card);
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(0,0,0,0.45);
    }

    h2 {
        text-align: center;
        color: var(--accent);
        margin-bottom: 20px;
        font-size: 1.6rem;
    }

    label {
        display: flex;
        margin-top: 12px;
        font-weight: 600;
    }

    input {
        width: 100%;
        padding: 5px;
        margin-top: 5px;
        border-radius: 8px;
        border: 1px solid #263453;
        background: #141c2b;
        color: var(--text);
        font-size: 1rem;
        outline: none;
        transition: 0.2s;
    }

    input:focus {
        border-color: var(--accent);
        box-shadow: 0 0 6px rgba(183, 109, 245, 0.4);
    }

    /* Botão salvar */
    button {
        width: 100%;
        background: var(--accent);
        border: none;
        padding: 12px;
        margin-top: 20px;
        border-radius: 10px;
        font-size: 1.05rem;
        font-weight: bold;
        cursor: pointer;
        color: #12061b;
        transition: 0.25s;
    }

    button:hover {
        filter: brightness(1.15);
        box-shadow: 0 0 15px rgba(183, 109, 245, 0.4);
    }


    footer {
    width: 100%;
    text-align: center;   /* centraliza o texto */
    margin-top: 60px;
    font-size: 13px;
    color: rgba(230, 238, 246, 0.6);
}


</style>
</head>

<body>

<header>
    <a class="voltar-btn" href="filmes_disponiveis.php">← Voltar</a>
    Editar Perfil
</header>

<div class="container">

<form action="atualiza_perfil.php" method="POST">
    <h2>Alterar Dados</h2>

    <label>Nome</label>
    <input type="text" name="nome" value="<?= $cliente['nome'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= $cliente['email'] ?>" required>

    <label>Telefone</label>
    <input type="text" name="telefone" value="<?= $cliente['telefone'] ?>">

    <a href="perfilatualizado.html"><button type="submit">💾 Salvar Alterações</button></a>
</form>

</div>
<footer>© Durval VHS • 2025</footer>
</body>

</html>


