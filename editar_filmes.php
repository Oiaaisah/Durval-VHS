<?php

if (!isset($_GET['id'])) {
    die("ID do filme não informado.");
}

$id = intval($_GET['id']); // segurança

require_once "conecta.php"; 

$sql = "SELECT * FROM filme WHERE id_filme = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Filme não encontrado.");
}

$filme = $result->fetch_assoc();

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Pegando valores
    $nome_filme      = trim($_POST['nome_filme']);
    $titulo_original = trim($_POST['titulo_original']);
    $data_lancamento = intval($_POST['data_lancamento']);
    $sinopse         = trim($_POST['sinopse']);
    $duracao         = trim($_POST['duracao']);
    $genero          = trim($_POST['genero']);
    $era             = trim($_POST['era']);
    $diretor         = trim($_POST['diretor']);
    $poster          = trim($_POST['poster']);

    // Query com prepared statement
    $sql_update = "UPDATE filme SET
        nome_filme = ?,
        titulo_original = ?,
        data_lancamento = ?,
        sinopse = ?,
        duracao = ?,
        genero = ?,
        era = ?,
        diretor = ?,
        poster = ?
        WHERE id_filme = ?";

    $stmt = $conn->prepare($sql_update);

    $stmt->bind_param(
        "ssissssssi",
        $nome_filme,
        $titulo_original,
        $data_lancamento,
        $sinopse,
        $duracao,
        $genero,
        $era,
        $diretor,
        $poster,
        $id
    );

    if ($stmt->execute()) {
        $mensagem = "Filme atualizado com sucesso!";

        // Atualiza os dados na página
        $filme = array_merge($filme, $_POST);
    } else {
        $mensagem = "Erro ao atualizar: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" href="VHS.png">
    <title>Editar Filme • Admin</title>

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

        header {
            background: var(--bg2);
            padding: 15px 25px;
            text-align: center;
            font-size: 1.4rem;
            letter-spacing: 2px;
            border-bottom: 1px solid #28324a;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }


        /* Botão Voltar */
        .voltar-btn {
            position: absolute;
            left: 25px;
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
            transform: translateX(-3px);
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 20px;
            background: var(--card);
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.35);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--accent);
        }

        label {
            display: block;
            margin: 12px 0 6px;
            font-size: 0.95rem;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            background: #141c2b;
            color: var(--text);
            font-size: 0.95rem;
            outline: none;
        }

        textarea {
            height: 120px;
            resize: none;
        }

        .btn-save {
            width: 100%;
            background: var(--accent);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 18px;
            transition: 0.2s;
            color: #0b0613;
        }

        .btn-save:hover {
            filter: brightness(1.15);
        }

        .mensagem {
            text-align: center;
            margin-top: 15px;
            font-size: 1rem;
            color: var(--accent);
            font-weight: bold;
        }

        .poster-preview {
            width: 130px;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            margin: 10px auto 20px;
        }

        footer {
            margin-top: 60px;
            font-size: 13px;
            color: rgba(230, 238, 246, 0.6);
        }
    </style>
</head>

<body>

    <header>
        <a class="voltar-btn" href="menu_admin.html">← Voltar</a>
        ADMIN • Editar Filme
    </header>

    <div class="container">

        <h2>Editar: <?= htmlspecialchars($filme['nome_filme']) ?></h2>

        <?php if (!empty($filme['poster'])): ?>
            <img class="poster-preview" src="<?= htmlspecialchars($filme['poster']) ?>">
        <?php endif; ?>

        <form method="POST">

            <label>Nome do Filme</label>
            <input type="text" name="nome_filme" value="<?= htmlspecialchars($filme['nome_filme']) ?>" required>

            <label>Título Original</label>
            <input type="text" name="titulo_original" value="<?= htmlspecialchars($filme['titulo_original']) ?>" required>

            <label>Ano de Lançamento</label>
            <input type="number" min="1900" max="2099" name="data_lancamento" value="<?= htmlspecialchars($filme['data_lancamento']) ?>" required>

            <label>Duração</label>
            <input type="text" name="duracao" value="<?= htmlspecialchars($filme['duracao']) ?>" required>

            <label>Gênero</label>
            <input type="text" name="genero" value="<?= htmlspecialchars($filme['genero']) ?>" required>

            <label>Era</label>
            <input type="text" name="era" value="<?= htmlspecialchars($filme['era']) ?>" required>

            <label>Diretor</label>
            <input type="text" name="diretor" value="<?= htmlspecialchars($filme['diretor']) ?>" required>

            <label>Sinopse</label>
            <textarea name="sinopse"><?= htmlspecialchars($filme['sinopse']) ?></textarea>

            <label>URL do Poster</label>
            <input type="text" name="poster" value="<?= htmlspecialchars($filme['poster']) ?>">

            <label>Valor</label>
            <input type="number" name="valor" value="<?= htmlspecialchars($filme['valor']) ?>">

            <label>Estoque</label>
            <input type="number" name="estoque" value="<?= htmlspecialchars($filme['estoque']) ?>">

            <button class="btn-save" type="submit">💾 Salvar alterações</button>

        </form>

        <?php if ($mensagem): ?>
            <p class="mensagem"><?= $mensagem ?></p>
        <?php endif; ?>

    </div>
    <footer>© Durval VHS • 2025</footer>
</body>

</html>