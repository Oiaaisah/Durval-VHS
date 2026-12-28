<?php
include 'conecta.php';

if (!isset($_GET['id'])) {
    header("Location: pedidos.php");
    exit();
}

$id = intval($_GET['id']);

// Atualiza pedido para devolvido e registra data_devolucao
$sql = "UPDATE pedido 
        SET status_pedido = 'Devolvido',
            data_validade = NOW()
        WHERE id_pedido = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: pedidos.php?msg=Devolvido_ok");
} else {
    echo "Erro ao atualizar: " . $conn->error;
}
?>
