<?php
include 'conecta.php';
session_start();

// Verifica login
if (!isset($_SESSION['id_usuario'])) {
    die("
        Você precisa estar logado para alugar um filme.<br><br>
        <a href='login.php'><button>Fazer login</button></a>
    ");
}

// Verifica ID do filme
if (!isset($_GET['id'])) {
    die("Filme inválido. <br><br> <a href='filmes_disponiveis.php'>Voltar</a>");
}

$id_filme = intval($_GET['id']);
$id_usuario = intval($_SESSION['id_usuario']);


// 1 — Verificar filme e estoque com segurança
$sql = "SELECT valor, estoque FROM filme WHERE id_filme = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_filme);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Filme não encontrado. <br><br> <a href='filmes_disponiveis.php'>Voltar</a>");
}

$dados = $result->fetch_assoc();
$valor_filme = $dados['valor'];
$estoque = $dados['estoque'];



if ($estoque <= 0) {
    die("Este filme está sem estoque no momento. <br><br>
        <a href='filmes_disponiveis.php'>Voltar</a>");
}


$sqlDup = "SELECT id_pedido FROM pedido WHERE id_usuario=? AND id_filme=? AND status_pedido='Pendente'";
$stmtDup = $conn->prepare($sqlDup);
$stmtDup->bind_param("ii", $id_usuario, $id_filme);
$stmtDup->execute();
$res_check = $stmtDup->get_result();

if ($res_check->num_rows > 0) {
    die("Você já alugou esse filme, retire na loja! <br><br>
        <a href='meus_filmes.php'>Ver meus filmes</a>");
}


// 4 — Registrar o aluguel
$sql_alugar = "INSERT INTO pedido 
(id_usuario, id_filme, data_pedido, status_pedido, total) 
VALUES (?, ?, NOW(), 'Pendente', ?)";

$stmtAlugar = $conn->prepare($sql_alugar);
$stmtAlugar->bind_param("iid", $id_usuario, $id_filme, $valor_filme);

if ($stmtAlugar->execute()) {

    // Atualizar estoque
    $sql_update_estoque = "UPDATE filme SET estoque = estoque - 1 WHERE id_filme = ?";
    $stmtEst = $conn->prepare($sql_update_estoque);
    $stmtEst->bind_param("i", $id_filme);
    $stmtEst->execute();

    $mensagem = "Filme alugado com sucesso!";
} else {
    $mensagem = "Erro ao alugar filme: " . $conn->error;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="VHS.png">
    <title>Aluguel Realizado</title>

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

        .container {
            max-width: 600px;
            margin: 100px auto;
            background: var(--card);
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.45);
        }

        h2 {
            color: var(--accent);
            margin-bottom: 20px;
        }

        .msg {
            font-size: 1.1rem;
            margin-bottom: 25px;
        }

        .btn {
            background: var(--accent);
            color: #12061b;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            filter: brightness(1.15);
        }

        footer {
            margin-top: 60px;
            font-size: 13px;
            color: rgba(230, 238, 246, 0.6);
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>📀 Aluguel Efetuado</h2>
        <div class="msg"><?= $mensagem ?></div>
        <a href="filmes_disponiveis.php" class="btn">Voltar ao Catálogo</a>
    </div>

    <footer>© Durval VHS • 2025</footer>
</body>

</html>