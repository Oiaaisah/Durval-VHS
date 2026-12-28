<?php
include 'conecta.php';

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    die("Dados inválidos.");
}

$id = intval($_GET['id']);
$status = $_GET['status'];

$sql = "UPDATE pedido SET status_pedido = '$status' WHERE id_pedido = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: pedidos.php?msg=Status atualizado com sucesso");
    exit;
} else {
    echo "Erro: " . $conn->error;
}
