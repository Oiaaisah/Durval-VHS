<?php
include 'conecta.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    die("Você precisa estar logado para solicitar uma entrega.");
}

$id_usuario = $_SESSION['id_usuario'];
$telefone  = $_POST['telefone'];
$endereco  = $_POST['endereco'];
$filme     = $_POST['filme'];
$horario   = $_POST['horario'];

$id_pedido

$sql = "INSERT INTO entrega (id_usuario, telefone, endereco, filme, horario, data_pedido)
        VALUES (?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isssss", $id_usuario, $telefone, $endereco, $filme, $horario);

if ($stmt->execute()) {
    header("Location: meus_pedidos.php?ok=1");
    exit;
} else {
    echo "Erro ao registrar entrega: " . $conn->error;
}
?>
