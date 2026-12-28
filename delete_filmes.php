<?php
include'conecta.php';

// Verifica se recebeu um ID válido
if (!isset($_GET['id'])) {
    echo "ID inválido!";
    exit;
}

$id = intval($_GET['id']); // segurança básica

// Apaga o filme do banco
$sql = "DELETE FROM filme WHERE id_filme = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: lista_filmes.php?delete=success");
    exit;
} else {
    echo "Erro ao excluir: " . $conn->error;
}
?>
