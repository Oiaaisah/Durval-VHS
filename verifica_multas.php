<?php
include 'conecta.php';

// valor da multa por dia
$valorMultaPorDia = 5.00;

// atualiza pedidos em atraso
$sql = "
    UPDATE pedido
    SET 
        multa = DATEDIFF(NOW(), data_validade) * $valorMultaPorDia,
        status_pedido = 'atrasado'
    WHERE data_validade < NOW()
      AND status_pedido NOT IN ('devolvido', 'cancelado')
";

mysqli_query($conn, $sql);
?>