<?php
session_start(); // sempre primeiro

include 'conecta.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}


$id = intval($_SESSION['id_usuario']);

$sql = "SELECT p.*, f.nome_filme, e.id_retirada
        FROM pedido p
        JOIN filme f ON p.id_filme = f.id_filme
        LEFT JOIN retirada e ON e.id_pedido = p.id_pedido
        WHERE p.id_usuario = $id
        ORDER BY p.data_pedido DESC";



$res = $conn->query($sql);
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Meus Pedidos</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0b0f1a;
            color: #fff;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            background: #111827;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px #00008060;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
            color: #9ab4ff;
            text-shadow: 0 0 5px #0006;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
            margin-bottom: 25px;
        }

        table th {
            background: #1e273d;
            padding: 12px;
            text-align: left;
            font-size: 15px;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #222;
        }

        tr:hover {
            background: #1a2333;
        }

        a.btn {
            display: inline-block;
            padding: 10px 18px;
            background: #1e40af;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
            font-weight: bold;
        }

        a.btn:hover {
            background: #3b82f6;
        }

        .center {
            text-align: center;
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


         .renovar {
            background:  #703e91ff;
            color: white;
        }

        .renovar:hover {
            filter: brightness(1.15);
        }

        .cancelar {
            background: #f54242;
            color: #fff;
        }

        .cancelar:hover {
            filter: brightness(1.2);
        }

        .devolvido {
            background: #60a5fa;
            color: #fff;
        }

        .devolvido:hover {
            filter: brightness(1.2);
        }

        
    
    </style>
</head>

<body>

    <div class="container">
        <h2>Meus Pedidos</h2>

    <table>
    <tr>
        <th>#</th>
        <th>Filme</th>
        <th>Data do Pedido</th>
        <th>Data de Devolução</th>
        <th>Status</th>
        <th>Valor</th>
        <th>Multa</th>
        <th>Total</th>
        <th>Ações</th>

    </tr>

    <?php while ($p = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $p['id_pedido'] ?></td>
            <td><?= htmlspecialchars($p['nome_filme']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?></td>
            <td>
                <?php
                if ($p['status_pedido'] == 'Pendente') {
                    echo "Aguardando retirada";
                } elseif (!empty($p['data_validade'])) {
                    echo date("d/m/Y", strtotime($p['data_validade']));
                } else {
                    echo "—";
                }
                ?>
            </td>

                <td>
                <?php
                 if (
                    $p['status_pedido'] == 'Concluído' &&
                    !empty($p['data_validade']) &&
                    strtotime($p['data_validade']) < time()
                ) {
                echo '<span style="color:#f87171; font-weight:bold;">Atrasado</span>';
                 } else {
                 echo htmlspecialchars($p['status_pedido']);
                 }
             ?>
</td>


<?php
$valor_base = $p['total'];

$multa = (
    $p['status_pedido'] != 'Devolvido' &&
    !empty($p['data_validade']) &&
    strtotime($p['data_validade']) < time()
) ? 7.90 : 0;


$total_final = $valor_base + $multa;
?>

<td>R$ <?= number_format($valor_base, 2, ',', '.') ?></td>

<td>
    <?php if ($multa > 0): ?>
        <span style="color:#f87171; font-weight:bold;">
            R$ <?= number_format($multa, 2, ',', '.') ?>
        </span>
    <?php else: ?>
        —
    <?php endif; ?>
</td>

<td style="font-weight:bold;">
    R$ <?= number_format($total_final, 2, ',', '.') ?>
</td>

             
<td>

   <?php if ($p['status_pedido'] == 'Pendente' ): ?>
    <a href="cancelar_pedido.php?id=<?= $p['id_pedido']?>">
        <button class="btn cancelar">Cancelar</button>
    </a>
<?php endif; ?>

   <?php
$atrasado = (
    $p['status_pedido'] == 'Concluído' &&
    !empty($p['data_validade']) &&
    strtotime($p['data_validade']) < time()
);
?>

<?php if ($p['status_pedido'] == 'Concluído' && !$atrasado): ?>
    <a href="renovar_pedido.php?id=<?= $p['id_pedido']?>"
       onclick="return confirm('Deseja realmente renovar este pedido por +7 dias e +R$ 7,90?');">
        <button class="btn renovar">Renovar</button>
    </a>
<?php elseif ($atrasado): ?>
    <span style="color:#f87171; font-weight:bold;">Renovação bloqueada</span>
<?php endif; ?>

<?php if ($p['status_pedido'] == 'Devolvido' ): ?>
        <button class="btn devolvido">Devolvido</button>
    </a>
<?php endif; ?>

</td>

            
         
        </tr>
    <?php endwhile; ?>
</table>



        <p class="center">
            <a href="filmes_disponiveis.php" class="btn">Voltar ao Catálogo</a>
        </p>
    </div>

</body>

</html>
