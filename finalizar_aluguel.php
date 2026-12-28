<?php
include 'conecta.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    die("Você precisa estar logado.");
}

$id_usuario = intval($_SESSION['id_usuario']);
$id_filme   = intval($_POST['id_filme']);

// Sanitização básica
$rua     = $_POST['rua'];
$numero  = $_POST['numero'];
$bairro  = $_POST['bairro'];
$cidade  = $_POST['cidade'];
$estado  = $_POST['estado'];
$cep     = $_POST['cep'];
$pagamento = $_POST['pagamento'];



/* -------------------------------------------------------
   1. VERIFICAR ESTOQUE E VALOR DO FILME
---------------------------------------------------------*/
$stmt = $conn->prepare("SELECT valor, estoque FROM filme WHERE id_filme = ? LIMIT 1");
$stmt->bind_param("i", $id_filme);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Filme não encontrado.");
}

$filme = $result->fetch_assoc();

if ($filme['estoque'] <= 0) {
    die("Sem estoque.");
}

$valor = $filme['valor'];



// Verifica se usuário já possui endereço
$stmt = $conn->prepare("SELECT id_endereco FROM endereco WHERE id_usuario = ? LIMIT 1");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$res_end = $stmt->get_result();

if ($res_end->num_rows > 0) {
    // Atualizar endereço existente
    $row = $res_end->fetch_assoc();
    $id_endereco = $row['id_endereco'];

    $stmt = $conn->prepare("UPDATE endereco 
        SET rua=?, numero=?, bairro=?, cidade=?, estado=?, cep=?
        WHERE id_endereco=?");
    $stmt->bind_param("ssssssi", $rua, $numero, $bairro, $cidade, $estado, $cep, $id_endereco);
    $stmt->execute();

} else {
    // Criar novo endereço
    $stmt = $conn->prepare("INSERT INTO endereco 
        (id_usuario, rua, numero, bairro, cidade, estado, cep)
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("issssss", $id_usuario, $rua, $numero, $bairro, $cidade, $estado, $cep);
    $stmt->execute();
    $id_endereco = $stmt->insert_id;
}


$stmt = $conn->prepare("
    INSERT INTO pedido 
    (id_usuario, id_filme, id_endereco, data_pedido, status_pedido, total, pagamento)
    VALUES (?, ?, ?, NOW(), 'Pendente', ?, ?)
");

$stmt->bind_param("iidds", $id_usuario, $id_filme, $id_endereco, $valor, $pagamento);


if (!$stmt->execute()) {
    die("Erro ao registrar pedido: " . $conn->error);
}

$id_pedido = $stmt->insert_id;



$stmt = $conn->prepare("UPDATE filme SET estoque = estoque - 1 WHERE id_filme = ?");
$stmt->bind_param("i", $id_filme);
$stmt->execute();


header("Location: meus_pedidos.php?ok=1");
exit;
?>
