<?php
session_start();
include 'conecta.php';

if (!isset($_SESSION['id_cliente'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id_cliente'];

$sql = "SELECT nome, email, telefone FROM cliente WHERE id_cliente = $id";
$result = $conn->query($sql);
$cliente = $result->fetch_assoc();

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = $_POST['nome'];
    $email    = $_POST['email'];
    $telefone = $_POST['telefone'];

    $sql_up = "UPDATE cliente 
               SET nome='$nome', email='$email', telefone='$telefone' 
               WHERE id_cliente=$id";

    if ($conn->query($sql_up)) {
        $mensagem = "Dados atualizados com sucesso!";
    } else {
        $mensagem = "Erro ao atualizar: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Meu Perfil</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #0b0f19;
        color: #fff;
    }

    /* MENU SUPERIOR */
    header {
        width: 100%;
        background-color: #0d1326;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 10px rgba(0,0,0,0.4);
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 26px;
        font-weight: bold;
    }

    .logo span:nth-child(1){ color: #ff625b; }
    .logo span:nth-child(2){ color: #5adbb5; }
    .logo span:nth-child(3){ color: #f4d35e; }

    nav a {
        margin-left: 20px;
        text-decoration: none;
        color: #cfcfcf;
        font-size: 16px;
        font-weight: 500;
        transition: 0.2s;
    }
    nav a:hover {
        color: #9b59ff;
    }

    /* CONTAINER */
    .container {
        width: 100%;
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    .card {
        background: #1a2337;
        width: 450px;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    }

    h2 {
        text-align: center;
        color: #c192ff;
    }

    label {
        display: block;
        margin-top: 15px;
        margin-bottom: 5px;
    }

    input {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: none;
        background: #0f1624;
        color: #fff;
        margin-bottom: 10px;
        font-size: 15px;
    }

    .btn {
        width: 100%;
        padding: 15px;
        background: #b46bff;
        border: none;
        border-radius: 10px;
        color: #000;
        font-size: 17px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
        margin-top: 10px;
    }

    .btn:hover {
        background: #d9a4ff;
    }

    .mensagem {
        text-align: center;
        margin-bottom: 15px;
        font-size: 16px;
        font-weight: bold;
        color: #52ff89;
    }
</style>
</head>

<body>

<header>
    <div class="logo">
        <span>Durval</span>
        <span>V</span>
        <span>H</span>
        <span>S</span>
    </div>

    <nav>
        <a href="menu_cliente.html">Menu</a>
        <a href="editar_perfil.php">Editar Perfil</a>
        <a href="alterar_senha.php">Alterar Senha</a>
        <a href="logout.php">Sair</a>
    </nav>
</header>

<div class="container">

    <div class="card">

        <?php if ($mensagem): ?>
            <p class="mensagem"><?= $mensagem ?></p>
        <?php endif; ?>

        <h2>Informações do Cliente</h2>

        <form method="POST">

            <label>Nome</label>
            <input type="text" name="nome" value="<?= $cliente['nome']; ?>" required>

            <label>E-mail</label>
            <input type="email" name="email" value="<?= $cliente['email']; ?>" required>

            <label>Telefone</label>
            <input type="text" name="telefone" value="<?= $cliente['telefone']; ?>" required>

            <button class="btn" type="submit">Salvar Alterações</button>
        </form>

    </div>
</div>

</body>
</html>
