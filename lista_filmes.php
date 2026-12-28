<?php
// ------- CONEXÃO ------- //
$host = "localhost";
$user = "root";
$pass = "";
$db = "projetoLocadora";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro ao conectar: " . $conn->connect_error);
}

$sql = "SELECT * FROM filme ORDER BY nome_filme ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Listar Filmes • Admin</title>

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

        /* header {
            background: var(--bg2);
            padding: 15px 25px;
            text-align: center;
            font-size: 1.4rem;
            letter-spacing: 2px;
            border-bottom: 1px solid #28324a;
        }*/

        header {
            background: #111624;
            padding: 20px;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #8ea4ff;
            letter-spacing: 1px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        }

        nav {
            background: #141a2b;
            border-bottom: 2px solid #273050;
        }

        nav ul {
            margin: 0;
            padding: 0;
            display: flex;
            list-style: none;
            justify-content: center;
        }

        nav ul li a {
            color: #cdd5ff;
            padding: 14px 20px;
            display: block;
            text-decoration: none;
            border-left: 1px solid #1f263b;
            border-right: 1px solid #1f263b;
            transition: 0.2s;
        }

        nav ul li a:hover {
            background: #1d2540;
            color: white;
            text-shadow: 0 0 6px #859aff;
        }


        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--accent);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
        }

        th,
        td {
            padding: 14px;
            text-align: left;
        }

        th {
            background: #1a2235;
            color: var(--accent);
            font-size: 0.95rem;
            border-bottom: 1px solid #2d3853;
        }

        tr:nth-child(even) {
            background: #151d2c;
        }

        tr:hover {
            background: #202b42;
        }

        .btn {
            padding: 7px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: bold;
            transition: 0.2s;
        }

        .editar {
            background: var(--accent);
            color: #12061b;
        }

        .editar:hover {
            filter: brightness(1.15);
        }

        .excluir {
            background: #f54242;
            color: #fff;
        }

        .excluir:hover {
            filter: brightness(1.2);
        }

        .poster {
            width: 55px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }

        footer {
            margin-top: 60px;
            font-size: 13px;
            color: rgba(230, 238, 246, 0.6);
        }
    </style>
</head>

<body>

    <header>🎞️ Gerenciar Filmes</header>

    <nav>
        <ul>
            <li><a href="menu_admin.html">🏠 Início</a></li>
            <li><a href="cad_filmes.html">📽️ Cadastrar Filme</a></li>
            <li><a href="lista_filmes.php">🎞️ Gerenciar Filmes</a></li>
            <li><a href="lista_clientes.php">👥 Usuários</a></li>
            <li><a href="pedidos.php">📦 Pedidos</a></li>
            <li><a href="relatorios.php">📊 Relatórios</a></li>
            <li><a href="logout.php" class="logout">🚪 Sair</a></li>
        </ul>
    </nav>

    <div class="container">

        <h2>Filmes Cadastrados</h2>

        <table>
            <tr>
                <th>Poster</th>
                <th>Nome</th>
                <th>Ano</th>
                <th>Gênero</th>
                <th>Diretor</th>
                <th>Ações</th>
            </tr>

            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if ($row['poster']): ?>
                                <img src="<?= $row['poster'] ?>" class="poster">
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>

                        <td><?= $row['nome_filme'] ?></td>
                        <td><?= $row['data_lancamento'] ?></td>
                        <td><?= $row['genero'] ?></td>
                        <td><?= $row['diretor'] ?></td>
                        <td>
                            <a href="editar_filmes.php?id=<?= $row['id_filme'] ?>">
                                <button class="btn editar">Editar</button>
                            </a>
                            <a href="delete_filmes.php?id=<?= $row['id_filme'] ?>">
                                <button class="btn excluir">Excluir</button>
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding: 20px;">
                        Nenhum filme cadastrado.
                    </td>
                </tr>
            <?php endif; ?>
        </table>

    </div>
    <footer>© Durval VHS • 2025</footer>
</body>

</html>