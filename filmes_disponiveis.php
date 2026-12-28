<?php
include 'conecta.php';
session_start();

$busca   = $_GET['busca'] ?? '';
$genero  = $_GET['genero'] ?? '';
$popular = $_GET['popular'] ?? '';
$tempo   = $_GET['tempo'] ?? '';

$sql = "
    SELECT f.*, COUNT(p.id_pedido) AS total_alugado
    FROM filme f
    LEFT JOIN pedido p ON p.id_filme = f.id_filme
    WHERE 1=1
";

if ($busca) {
    $busca = $conn->real_escape_string($busca);
    $sql .= " AND (f.nome_filme LIKE '%$busca%' OR f.genero LIKE '%$busca%')";
}

if ($genero) {
    $genero = $conn->real_escape_string($genero);
    $sql .= " AND f.genero = '$genero'";
}

$sql .= " GROUP BY f.id_filme ";

if ($tempo == 'lancamento') {
    $sql .= " HAVING YEAR(f.data_lancamento) >= 2015 ";
} elseif ($tempo == 'classico') {
    $sql .= " HAVING YEAR(f.data_lancamento) < 2000 ";
}

if ($popular == 'mais') {
    $sql .= " ORDER BY total_alugado DESC ";
} elseif ($popular == 'menos') {
    $sql .= " ORDER BY total_alugado ASC ";
} else {
    $sql .= " ORDER BY f.nome_filme ";
}


?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Filmes Disponíveis</title>

    
    <style>
        body {
            background: #0b0f1a;
            color: #fff;
            font-family: Segoe UI, Arial;
            margin: 0;
        }

        header {
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            width: 100%;
            background: #0b1220;
            z-index: 1000;
            transition: transform 0.35s ease;
        }

        header.hide {
            transform: translateY(-100%);
        }

        header img {
            width: 150px;
            height: auto;
        }

        /* ===== NAVBAR ===== */
        nav {
            background: #131c32;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
        }

        nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 12px 25px;
            gap: 22px;
        }

        nav ul li a {
            color: #d6d8f3;
            text-decoration: none;
            font-size: 16px;
            padding: 8px 14px;
            border-radius: 6px;
            transition: 0.3s;
        }

        nav ul li a:hover {
            background: #2d3a67;
            color: #fff;
        }

        /* IDs com cores personalizadas */
        #filmes {
            --bg: #0f1724;
            --card: #0b1220;
            --accent: #82cbc4;
            --muted: #94a3b8;
        }

        #logout {
            --bg: #0f1724;
            --card: #0b1220;
            --accent: #ff914d;
            --muted: #94a3b8;
        }

        #pedidos {
            --bg: #0f1724;
            --card: #0b1220;
            --accent: #ff66c4;
            --muted: #94a3b8;
        }

        #perfil {
            --bg: #0f1724;
            --card: #0b1220;
            --accent: #0cc0df;
            --muted: #94a3b8;
        }

        nav a:hover {
            background: #2d3a67;
            color: var(--accent, #b76df5);
        }

        .container {
            max-width: 1100px;
            margin: 120px auto 40px;
            padding: 10px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: #1e273d;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
        }

        .poster {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #b76df5;
            color: #000;
            border-radius: 8px;
            text-decoration: none;
        }
        .filtro-select {
    padding: 12px;
    border-radius: 8px;
    border: none;
    background: #0b0f19;
    color: #bfcaff;
    font-size: 15px;
}

.filtro-btn {
    padding: 12px;
    background: #5d49e6;
    border: none;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.2s;
}

.filtro-btn:hover {
    background: #7a6cff;
}

        footer {
            margin-top: 60px;
            font-size: 13px;
            color: rgba(230, 238, 246, 0.6);
            text-align: center;
        }

    </style>
</head>

<body>

    <header id="menu">
        <img src="LogoSemFundo.png" alt="Logo Durval">
        <nav>
            <ul id="menu">
                <li><a id="filmes" href="filmes_disponiveis.php">🎬 Filmes</a></li>
                <li><a id="pedidos" href="meus_pedidos.php">📦 Meus Pedidos</a></li>
                <li><a id="perfil" href="editar_perfil.php">👤 Perfil</a></li>
                <li><a id="logout" href="logout.php">🚪 Sair</a></li>
            </ul>
        </nav>
    </header>
    <br>
    <br>
    <br>
    <div class="container">

        <h2>Catálogo</h2>

        <form method="GET" style="margin: 20px 0; text-align:center;">
    <input 
        type="text" 
        name="busca" 
        placeholder="Buscar filme..." 
        value="<?= isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : '' ?>"
        style="
            width: 60%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            outline: none;
            font-size: 16px;
            background: #1e273d;
            color: #fff;
        "
    >
    <button 
        type="submit"
        style="
            padding: 12px 16px;
            background: #b76df5;
            border: none;
            color: #000;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        "
    >🔍 Buscar</button>
</form>

<section class="card" style="margin-bottom:25px;">
    <h2>🎛️ Filtros rápidos</h2>

    <form method="GET" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;">

        <!-- mantém busca -->
        <input type="hidden" name="busca" value="<?= htmlspecialchars($_GET['busca'] ?? '') ?>">

        <!-- GÊNERO -->
        <select name="genero" class="filtro-select">
            <option value="">🎭 Todos os gêneros</option>
            <?php
            $gen = $conn->query("SELECT DISTINCT genero FROM filme ORDER BY genero");
            while ($g = $gen->fetch_assoc()):
            ?>
                <option value="<?= $g['genero'] ?>" <?= ($_GET['genero'] ?? '') == $g['genero'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($g['genero']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <!-- MAIS ALUGADOS -->
        <select name="popular" class="filtro-select">
            <option value="">🔥 Popularidade</option>
            <option value="mais">Mais alugados</option>
            <option value="menos">Menos alugados</option>
        </select>

        <!-- LANÇAMENTO / CLÁSSICO -->
        <select name="tempo" class="filtro-select">
            <option value="">🎞️ Todos</option>
            <option value="lancamento">Lançamentos (2015+)</option>
            <option value="classico">Clássicos (antes de 2000)</option>
        </select>

        <button type="submit" class="filtro-btn">Aplicar filtros</button>
    </form>
</section>



<div class="grid" id="listaFilmes">
<?php
$res = $conn->query($sql);

if ($res && $res->num_rows > 0):
    while ($f = $res->fetch_assoc()):
?>
        <div class="card">
            <img src="<?= htmlspecialchars($f['poster'] ?: 'imagens/sem_poster.png') ?>" class="poster" alt="">
            <h3 style="color:#b76df5"><?= htmlspecialchars($f['nome_filme']) ?></h3>

            <p style="color:#c9c9c9">
                <?= htmlspecialchars($f['genero']) ?> •
                <?= htmlspecialchars($f['data_lancamento']) ?>
            </p>

            <p>🔥 Alugado <?= $f['total_alugado'] ?>x</p>

            <p>R$ <?= number_format($f['valor'], 2, ',', '.') ?></p>

            <a class="btn" href="detalhes_filmes.php?id=<?= $f['id_filme'] ?>">Ver Detalhes</a>

            <?php if (isset($_SESSION['id_usuario'])): ?>
                <a class="btn" style="background:#4caf50;margin-left:6px"
                   href="alugar_form.php?id=<?= $f['id_filme'] ?>">Alugar</a>
            <?php endif; ?>
        </div>
<?php
    endwhile;
else:
?>
    <p style="text-align:center;">Nenhum filme encontrado.</p>
<?php endif; ?>
</div>

   

    <!-- SCRIPT PARA ESCONDER O MENU AO ROLAR -->
    <script>
        let lastScroll = 0;
        const header = document.getElementById("menu");

        window.addEventListener("scroll", () => {
            const currentScroll = window.pageYOffset;

            if (currentScroll > lastScroll && currentScroll > 80) {
                header.classList.add("hide");
            } else {
                header.classList.remove("hide");
            }

            lastScroll = currentScroll;
        });

        
    </script>
<footer>© Durval VHS • 2025</footer>
</body>
</html>