<?php
session_start();
include 'conecta.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Pega o ID do pedido passado por GET
$id_pedido = isset($_GET['id']) ? intval($_GET['id']) : 0;
$id_usuario = intval($_SESSION['id_usuario']);

if ($id_pedido <= 0) {
    die("Pedido inválido.");
}

// Atualiza o status para "Cancelado pelo usuário"
$sql = "UPDATE pedido 
        SET status_pedido = 'Cancelado' 
        WHERE id_pedido = $id_pedido 
          AND id_usuario = $id_usuario";

if ($conn->query($sql)) {
    header("Location: meus_pedidos.php?msg=Cancelado");
    exit();
} else {
    die("Erro ao cancelar o pedido: " . $conn->error);
}
?>
