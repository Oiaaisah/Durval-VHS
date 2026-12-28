<?php
include 'conecta.php';
include 'verifica_multas.php';


// Consulta pedidos
$sql = "
    SELECT 
        p.id_pedido,
        p.data_pedido,
        p.data_validade,
        p.status_pedido,
        p.multa,
        u.nome AS nome_usuario,
        f.nome_filme AS nome_filme
    FROM pedido p
    INNER JOIN usuario u ON p.id_usuario = u.id_usuario
    INNER JOIN filme f ON p.id_filme = f.id_filme
    ORDER BY p.data_pedido DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Pedidos • Administração</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ---------- ESTILO GERAL ---------- */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #0b0f19;
    color: #e3e4fa;
}

header {
    background: #111624;
    padding: 20px;
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    color: #8ea4ff;
    letter-spacing: 1px;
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
    transition: 0.2s;
}
nav ul li a:hover {
    background: #1d2540;
    color: white;
}

.logout {
    color: #ff6b6b !important;
    font-weight: bold;
}

main {
    max-width: 1000px;
    margin: 40px auto;
    background: #121827;
    padding: 25px;
    border-radius: 12px;
}

/* ---------- TABELA AJUSTADA ---------- */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    table-layout: fixed; /* <-- deixa tudo alinhado */
}

table th, table td {
    padding: 10px 12px;
    border-bottom: 1px solid #273050;
    text-align: left;
    font-size: 15px;
}

table {
    overflow-x: auto;
    display: block;
}

/* Larguras definidas para 8 colunas */
table th:nth-child(1),
table td:nth-child(1) { width: 60px; }    /* ID */

table th:nth-child(2),
table td:nth-child(2) { width: 160px; }   /* Cliente */

table th:nth-child(3),
table td:nth-child(3) { width: 180px; }   /* Filme */

table th:nth-child(4),
table td:nth-child(4) { width: 140px; }   /* Data Pedido */

table th:nth-child(5),
table td:nth-child(5) { width: 110px; }   /* Validade */

table th:nth-child(6),
table td:nth-child(6) { width: 100px; }   /* Multa */

table th:nth-child(7),
table td:nth-child(7) { width: 100px; }   /* Status */

table th:nth-child(8),
table td:nth-child(8) { width: 170px; }   /* Ações */

table td:nth-child(7),
table th:nth-child(7),
table td:nth-child(8),
table th:nth-child(8) {
    text-align: center;
}



table th {
    background: #1d2540;
    color: #bfcaff;
}


/* STATUS */
.status {
    font-weight: bold;
}
.status.pendente { color: #ffd27f; }
.status.alugado { color: #90ee90; }
.status.devolvido { color: #60a5fa; }
.status.atrasado {
    color: #ff6b6b;
}


/* BOTÕES */
.action-buttons {
    display: flex;
    gap: 8px;
}
.btn-action {
    padding: 8px 14px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.85rem;
    font-weight: bold;
    text-decoration: none;
    transition: 0.25s;
}

/* Retirado */
.btn-retirar {
    background: #3b82f6;
    color: white;
}
.btn-retirar:hover {
    background: #60a5fa;
}

/* Devolvido */
.btn-devolver {
    background: #10b981;
    color: white;
}
.btn-devolver:hover {
    background: #34d399;
}
</style>
</head>

<body>

<header>📦 Pedidos — Área Administrativa</header>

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

<main>
    <h2>Lista de Pedidos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Filme</th>
            <th>Data Pedido</th>
            <th>Validade</th>
            <th>Multa</th>
            <th>Status</th>
            <th>Ações</th>

        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id_pedido'] ?></td>
                    <td><?= $row['nome_usuario'] ?></td>
                    <td><?= $row['nome_filme'] ?></td>
                   <td><?= date('d/m/Y H:i', strtotime($row['data_pedido'])) ?></td>
                   <td><?= $row['data_validade'] ? date('d/m/Y', strtotime($row['data_validade']))  : '-' ?></td>
                   <td> <?php
                    if ($row['multa'] > 0) {
                         echo 'R$ ' . number_format($row['multa'], 2, ',', '.');
                    } else {
                            echo '-';
                                }?>
                    </td>
                    <td class="status <?= strtolower($row['status_pedido']) ?>"><?= $row['status_pedido'] ?>
                    </td>
                    <td>
                        <div class="action-buttons">

                            <?php if ($row['status_pedido'] == 'Pendente'): ?>
                                <a class="btn-action btn-retirar"
                                   href="marcar_retirada.php?id=<?= $row['id_pedido'] ?>">
                                    Retirado
                                </a>
                            <?php endif; ?>

                            <?php if ($row['status_pedido'] == 'Concluído' ||$row['status_pedido'] == 'Atrasado' ): ?>
                                <a class="btn-action btn-devolver"
                                   href="marcar_Devolvido.php?id=<?= $row['id_pedido'] ?>">
                                    Devolvido
                                </a>
                            <?php endif; ?>

                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>

        <?php else: ?>
            <tr>
                <td colspan="8">Nenhum pedido encontrado.</td>
            </tr>
        <?php endif; ?>

    </table>

</main>
</body>
</html>
