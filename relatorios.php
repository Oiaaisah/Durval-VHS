<?php
include "conecta.php";

// FILTRO POR PERÍODO
$inicio = $_GET['inicio'] ?? date("Y-m-01");
$fim    = $_GET['fim'] ?? date("Y-m-t");

$inicio = $conn->real_escape_string($inicio);
$fim = $conn->real_escape_string($fim);

// TOTAL DE CLIENTES
$sql = "SELECT COUNT(*) AS total FROM usuario WHERE perfil = 'cliente'";
$totalClientes = $conn->query($sql)->fetch_assoc()['total'];

// TOTAL DE PEDIDOS
$sql = "SELECT COUNT(*) AS total 
        FROM pedido 
        WHERE data_pedido BETWEEN '$inicio' AND '$fim'";
$totalPedidos = $conn->query($sql)->fetch_assoc()['total'];

// FUNÇÃO DE CONTAGEM
function contarStatus($conn, $status, $inicio, $fim)
{
    $sql = "SELECT COUNT(*) AS total 
            FROM pedido 
            WHERE status_pedido = '$status'
            AND data_pedido BETWEEN '$inicio' AND '$fim'";
    return $conn->query($sql)->fetch_assoc()['total'] ?? 0;
}

$pendentes  = contarStatus($conn, 'Pendente', $inicio, $fim);
$concluidos = contarStatus($conn, 'Concluído', $inicio, $fim);
$cancelados = contarStatus($conn, 'Cancelado', $inicio, $fim);
$devolvidos = contarStatus($conn, 'Devolvido', $inicio, $fim);

// NOVO: CONTAR RENOVAÇÕES REAL OFICIAL
$sql = "SELECT COUNT(*) AS total 
        FROM renovacao r
        JOIN pedido p ON p.id_pedido = r.id_pedido
        WHERE p.data_pedido BETWEEN '$inicio' AND '$fim'";
$renovados = $conn->query($sql)->fetch_assoc()['total'] ?? 0;

// FINANCEIRO - total recebido em aluguéis concluídos/devolvidos
$sql = "SELECT SUM(total) AS total 
        FROM pedido 
        WHERE status_pedido IN ('Concluído', 'Devolvido')
        AND data_pedido BETWEEN '$inicio' AND '$fim'";
$ganhos = $conn->query($sql)->fetch_assoc()['total'] ?? 0;

// FINANCEIRO - a receber
$sql = "SELECT SUM(total) AS total 
        FROM pedido 
        WHERE status_pedido = 'Pendente'
        AND data_pedido BETWEEN '$inicio' AND '$fim'";
$aReceber = $conn->query($sql)->fetch_assoc()['total'] ?? 0;

// FINANCEIRO - cancelado
$sql = "SELECT SUM(total) AS total 
        FROM pedido 
        WHERE status_pedido = 'Cancelado'
        AND data_pedido BETWEEN '$inicio' AND '$fim'";
$canceladoValor = $conn->query($sql)->fetch_assoc()['total'] ?? 0;
//MULTAS
$sql = "SELECT SUM(multa) AS total
        FROM pedido
        WHERE multa > 0
        AND data_pedido BETWEEN '$inicio' AND '$fim'";
$ganhoMultas = $conn->query($sql)->fetch_assoc()['total'] ?? 0;


// NOVO: SOMA DO DINHEIRO GANHO EM RENOVAÇÕES
$sql = "SELECT SUM(r.valor) AS total 
        FROM renovacao r
        JOIN pedido p ON p.id_pedido = r.id_pedido
        WHERE p.data_pedido BETWEEN '$inicio' AND '$fim'";
$ganhoRenovacoes = $conn->query($sql)->fetch_assoc()['total'] ?? 0;

// FILMES MAIS ALUGADOS
$sql = "SELECT f.nome_filme, COUNT(*) AS quantidade
        FROM pedido p
        JOIN filme f ON f.id_filme = p.id_filme
        WHERE p.data_pedido BETWEEN '$inicio' AND '$fim'
        GROUP BY f.id_filme
        ORDER BY quantidade DESC
        LIMIT 10";
$filmesMais = $conn->query($sql);

// CLIENTES QUE MAIS ALUGAM
$sql = "SELECT u.nome, COUNT(*) AS quantidade
        FROM pedido p
        JOIN usuario u ON u.id_usuario = p.id_usuario
        WHERE p.data_pedido BETWEEN '$inicio' AND '$fim'
        GROUP BY u.id_usuario
        ORDER BY quantidade DESC
        LIMIT 10";
$clientesMais = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Relatórios — Durval VHS</title>
<style>
body {
    margin: 0;
    background: #0b0f19;
    font-family: Arial, sans-serif;
    color: #333;
}
 h1{
        background: #111624;
        padding: 20px;
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        color: #8ea4ff;
        letter-spacing: 1px;
        box-shadow: 0 0 15px rgba(0,0,0,0.5);
    }
/* LOGO NO CANTO ESQUERDO */
.logo {
    position: fixed;
    top: 10px;
    left: 10px;
    width: 120px;
    z-index: 999;
}

/* GRID GERAL */
.grid-container {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 25px;
    padding: 30px;
}

/* SIDEBAR */
.sidebar {
    background: #c9c2dfff;
    padding: 25px;
    border-radius: 12px;
}

/* SIDEBAR */
.sidebar {
    background: #1d2540;
    padding: 25px;
    border-radius: 12px;
    height: fit-content;
}

.sidebar-title {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 20px;
    color:  #bfcaff;
    line-height: 1.2;
    text-align: center;
}

.menu-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.menu-list li {
    margin: 12px 0;
}

.menu-list a {
    text-decoration: none;
    padding: 12px;
    display: block;
    background:  #0b0f19;
    border-radius: 8px;
    color:  #bfcaff;
    font-size: 16px;
    box-shadow: 0px 2px 4px rgba(0,0,0,0.1);
    transition: 0.2s;
}

.menu-list a:hover {
    background: #cac3e6ff;
    transform: translateX(5px);
    color:white;
}

/* CARDS */
.card {
    background: #1d2540;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 10px #f5f2f21a;
    margin-bottom: 25px;
    
}
td, label{
    color:  white;
}



/* TABELAS IGUAL AO MODELO */
.styled-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.styled-table th {
    background:   #0b0f19;
    padding: 12px;
    text-align: left;
}

.styled-table td {
    padding: 12px;
    border-bottom: 1px solid #d8d8d8;
}

.styled-table tr:hover {
    background: #9a8fc3ff;
}

/* FILTRO */
.filter-form {
    display: flex;
    gap: 10px;
    align-items: center;
}

.filter-form input, .filter-form button {
    padding: 8px;
    border-radius: 6px;
}

.filter-form button {
    background: #5d49e6;
    color: white;
    border: none;
}

/* TITULOS */
h2, th {
    margin-top: 0;
    color:  #bfcaff;
    
}




</style>



</head>

<body>


<h1>📊 Relatórios do Sistema</h1>

<div class="grid-container">

    <!-- COLUNA LATERAL ESQUERDA (igual ao modelo da imagem) -->
    <aside class="sidebar">

        <aside class="sidebar">

    <h3 class="sidebar-title">Menu</h3>

    <ul class="menu-list">
        <li><a href="menu_admin.html">🏠 Início</a></li>
        <li><a href="cad_filmes.html">📽️ Cadastrar Filme</a></li>
        <li><a href="lista_filmes.php">🎞️ Gerenciar Filmes</a></li>
        <li><a href="lista_clientes.php">👥 Usuários</a></li>
        <li><a href="pedidos.php">📦 Pedidos</a></li>
        <li><a href="relatorios.php">📊 Relatórios</a></li>
        <li><a href="logout.php">🚪 Sair</a></li>
    </ul>

</aside>

    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main>

        <!-- FILTRO -->
        <section class="card">
            <h2>Filtrar por Período</h2>
            <form method="GET" class="filter-form">
                <label>Início:</label>
                <input type="date" name="inicio" value="<?= $inicio ?>">
                <label>Fim:</label>
                <input type="date" name="fim" value="<?= $fim ?>">
                <button type="submit">Filtrar</button>
            </form>
        </section>

        <!-- RESUMO GERAL -->
        <section class="card">
            <h2>Resumo Geral</h2>

            <table class="styled-table">
                <tr><th>Métrica</th><th>Valor</th></tr>
                <tr><td>Total de Clientes</td><td><?= $totalClientes ?></td></tr>
                <tr><td>Total de Pedidos</td><td><?= $totalPedidos ?></td></tr>
                <tr><td>Pedidos Pendentes</td><td><?= $pendentes ?></td></tr>
                <tr><td>Pedidos Concluídos</td><td><?= $concluidos ?></td></tr>
                <tr><td>Pedidos Devolvidos</td><td><?= $devolvidos ?></td></tr>
                <tr><td>Pedidos Cancelados</td><td><?= $cancelados ?></td></tr>
                <tr><td>Pedidos Renovados</td><td><?= $renovados ?></td></tr>
            </table>
        </section>

        <!-- FINANCEIRO -->
        <section class="card">
            <h2>Financeiro</h2>

            <table class="styled-table">
                <tr><th>Categoria</th><th>Valor</th></tr>
                <tr><td>Total recebido</td><td>R$ <?= number_format($ganhos,2,',','.') ?></td></tr>
                <tr><td>A receber</td><td>R$ <?= number_format($aReceber,2,',','.') ?></td></tr>
                <tr><td>Cancelado</td><td>R$ <?= number_format($canceladoValor,2,',','.') ?></td></tr>
                <tr><td>Ganhos com renovações</td><td>R$ <?= number_format($ganhoRenovacoes,2,',','.') ?></td></tr>
                <tr><td>Ganhos com multas</td><td>R$ <?= number_format($ganhoMultas, 2, ',', '.') ?></td></tr>

            

            </table>
        </section>

        <!-- FILMES MAIS ALUGADOS -->
        <section class="card">
            <h2>📽️ Filmes mais Alugados</h2>

            <table class="styled-table">
                <tr><th>Filme</th><th>Aluguéis</th></tr>
                <?php while ($f = $filmesMais->fetch_assoc()): ?>
                <tr><td><?= $f['nome_filme'] ?></td><td><?= $f['quantidade'] ?></td></tr>
                <?php endwhile; ?>
            </table>
        </section>

        <!-- CLIENTES MAIS ALUGAM -->
        <section class="card">
            <h2>👥 Clientes que mais Alugam</h2>

            <table class="styled-table">
                <tr><th>Cliente</th><th>Aluguéis</th></tr>
                <?php while ($c = $clientesMais->fetch_assoc()): ?>
                <tr><td><?= $c['nome'] ?></td><td><?= $c['quantidade'] ?></td></tr>
                <?php endwhile; ?>
            </table>
        </section>

    </main>
</div>

</body>

</html>
