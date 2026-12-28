<?php
session_start();
include 'conecta.php';

// Verifica login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_pedido = intval($_GET['id']);
$id_usuario = intval($_SESSION['id_usuario']);

// Verifica se o pedido pertence ao usuário e se pode renovar
$sql = "SELECT * FROM pedido 
        WHERE id_pedido = $id_pedido 
        AND id_usuario = $id_usuario";

$res = $conn->query($sql);

if ($res->num_rows == 0) {
    die("Pedido inválido.");
}

$p = $res->fetch_assoc();

// Impedir renovar pendentes / cancelados
if ($p['status_pedido'] == "Pendente" || $p['status_pedido'] == "Cancelado") {
    die("Este pedido não pode ser renovado.");
}

// Valor da renovação
$valor_renov = 7.90;

// 1 — Atualiza o pedido
$sql_update = "
    UPDATE pedido
    SET total = total + $valor_renov,
        data_validade = DATE_ADD(data_validade, INTERVAL 7 DAY)
    WHERE id_pedido = $id_pedido
";
$conn->query($sql_update);

// 2 — Registra a renovação
$sql_renov = "
    INSERT INTO renovacao (id_pedido, data_renovacao, valor)
    VALUES ($id_pedido, NOW(), $valor_renov)
";

$conn->query($sql_renov);

// Volta para a página dos pedidos
header("Location: meus_pedidos.php");
exit();
?>
