<?php


include 'conecta.php';

$sql = "SELECT id_usuario, nome, email, perfil FROM usuario WHERE perfil = 'cliente'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>
  <style>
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
        box-shadow: 0 0 15px rgba(0,0,0,0.5);
    }

    /* Botões de ação na tabela */
.btn {
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: bold;
    text-decoration: none;
    color: white;
    transition: 0.25s;
    border: none;
    cursor: pointer;
}


.btn-editar {
    background: #3b82f6; /* azul */
}
.btn-editar:hover {
    background: #60a5fa;
  
}

.btn-excluir {
    background: #ef4444; /* vermelho */
}
.btn-excluir:hover {
    background: #f87171;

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
        box-shadow: 0 0 20px rgba(0,0,0,0.4);
    }

    h2 {
        color: #9bb4ff;
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table th, table td {
        padding: 12px;
        border-bottom: 1px solid #273050;
    }

    table th {
        background: #1d2540;
        color: #bfcaff;
        text-align: left;
    }

    tr:hover {
        background: #1a2033;
    }

    table td a 
    {
        text-decoration: none;
        color: #ff6b6b;
    }
    a:hover {text-decoration: underline;}


    
    </style>
</head>
<body>
    <header>👥Clientes Cadastrados</header>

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

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Ações</th>
        </tr>

        <?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id_usuario']."</td>
                <td>".$row['nome']."</td>
                <td>".$row['email']."</td>
                <td>
                    <a class='btn btn-excluir' href='excluir_cliente.php?id_usuario=".$row['id_usuario']."' onclick=\"return confirm('Deseja excluir?');\">Excluir</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>Nenhum cliente encontrado.</td></tr>";
}
?>

    </table>

</main>


</body>
</html>

<?php $conn->close(); ?>