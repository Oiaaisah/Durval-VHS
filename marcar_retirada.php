<?php
include 'conecta.php';

if (!isset($_GET['id'])) {
    header("Location: pedidos.php");
    exit();
}

$id = intval($_GET['id']);

// Atualiza o pedido para concluído e define validade +7 dias
$sql = "UPDATE pedido 
        SET status_pedido = 'Concluido',
            data_validade = DATE_ADD(NOW(), INTERVAL 7 DAY)
        WHERE id_pedido = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: pedidos.php?msg=retirado_ok");
} else {
    echo "Erro ao atualizar: " . $conn->error;
}
?>
