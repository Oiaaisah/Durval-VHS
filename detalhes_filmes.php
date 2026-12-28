<?php
session_start();
include 'conecta.php';

// Verifica se foi enviado ?id= na URL
if (!isset($_GET['id'])) {
    die("Filme não encontrado.");
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM filme WHERE id_filme = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    die("Filme não encontrado.");
}

$filme = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="VHS.png">
    <title><?= $filme['nome_filme'] ?> • Detalhes</title>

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

        #voltar a {
            display: inline-block;
            background: transparent;
            border: 2px solid var(--accent);
            color: var(--accent);
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            font-size: 0.95rem;
            transition: 0.25s;
        }

        #voltar a:hover {
            background: var(--accent);
            color: #12061b;
            box-shadow: 0 0 12px rgba(183, 109, 245, 0.5);
            transform: translateX(-3px);
        }

        #alugar a {
            display: inline-block;
            background: transparent;
            border: 2px solid var(--accent);
            color: var(--accent);
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            font-size: 0.95rem;
            transition: 0.25s;
        }

        #alugar a:hover {
            background: var(--accent);
            color: #12061b;
            box-shadow: 0 0 12px rgba(183, 109, 245, 0.5);
            transform: translateX(-3px);
        }


        header {
            background: var(--bg2);
            padding: 15px 25px;
            text-align: center;
            font-size: 1.4rem;
            letter-spacing: 2px;
            border-bottom: 1px solid #28324a;
        }


        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.45);
        }

        .top {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .poster {
            width: 260px;
            height: 380px;
            object-fit: cover;
            border-radius: 8px;
        }

        h2 {
            margin: 0 0 10px;
            color: var(--accent);
        }

        .info {
            font-size: 1rem;
            margin: 6px 0;
        }

        .sinopse {
            margin-top: 25px;
            font-size: 1rem;
            line-height: 1.6rem;
            text-align: justify;
        }

        .btn {
            display: inline-block;
            background: var(--accent);
            color: #12061b;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
            font-size: 1rem;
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

    <header>🎬 Detalhes do Filme</header>

    <div class="container">
        <p id="voltar">
            <a href="filmes_disponiveis.php">← Voltar</a>
        </p>
        <div class="top">
            <div>
                <?php if ($filme['poster']): ?>
                    <img src="<?= $filme['poster'] ?>" class="poster">
                <?php endif; ?>
            </div>


            <div style="flex: 1; min-width: 250px;">
                <h2><?= $filme['nome_filme'] ?></h2>

                <div class="info"><b>Gênero:</b> <?= $filme['genero'] ?></div>
                <div class="info"><b>Ano:</b> <?= $filme['data_lancamento'] ?></div>
                <div class="info"><b>Diretor:</b> <?= $filme['diretor'] ?></div>
                <div class="info"><b>Duração:</b> <?= $filme['duracao'] ?></div>
                <div class="info"><b>Valor:</b> <?= $filme['valor'] ?></div>
                <div class="info"><b>Estoque:</b> <?= $filme['estoque'] ?></div>
                <?php if (isset($_SESSION['id_usuario'])): ?>
                    <p id="alugar"><a href="alugar_form.php?id=<?= $filme['id_filme'] ?>">Alugar</a></p>
                <?php else: ?>
                    <p><a href="login.php">Faça login para alugar</a></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="sinopse">
            <h3 style="color: var(--accent); margin-bottom: 8px;">Sinopse</h3>
            <?= nl2br($filme['sinopse']) ?>
        </div>

    </div>
    <footer>© Durval VHS • 2025</footer>
</body>

</html>