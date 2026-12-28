<?php
include 'conecta.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
  die("Você precisa estar logado. <a href='login.php'>Login</a>");
}

if (!isset($_GET['id'])) {
  die("Filme inválido.");
}

$id_usuario = intval($_SESSION['id_usuario']);
$id_filme = intval($_GET['id']);

// Consulta do filme
$sql = "SELECT id_filme, nome_filme, valor, estoque FROM filme WHERE id_filme = $id_filme LIMIT 1";
$res = $conn->query($sql);
$filme = $res->fetch_assoc();

if (!$filme) {
  die("Filme não encontrado.");
}

// Verificação de estoque
$semEstoque = false;
if ($filme['estoque'] <= 0) {
  $semEstoque = true;
}

// Consulta endereço
$end = null;
$sqlEnd = "SELECT * FROM endereco WHERE id_usuario = $id_usuario LIMIT 1";
$resEnd = $conn->query($sqlEnd);
if ($resEnd->num_rows) {
  $end = $resEnd->fetch_assoc();
}

$id_endereco = $end['id_endereco'] ?? null;
?>
<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <link rel="shortcut icon" href="VHS.png">
  <title>Finalizar Aluguel</title>

  <style>
    :root {
      --bg1: #0b0f1a;
      --bg2: #131a2c;
      --card: #1e273d;
      --border: #28324a;
      --text: #f5f6fa;
      --accent: #b76df5;
      --input-bg: #141c2b;
      --input-border: #2d3a53;
    }

    body {
      min-height: 100vh;
      margin: 0;
      background: var(--bg1);
      background: linear-gradient(180deg, var(--bg1), var(--bg2));
      color: var(--text);
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: "Segoe UI", sans-serif;
    }

    .login-container {
      background: var(--card);
      width: 480px;
      padding: 40px 45px;
      border-radius: 18px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.45);
      border: 1px solid var(--border);
      animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    h2 {
      text-align: center;
      color: var(--accent);
      margin-bottom: 10px;
    }

    p {
      text-align: center;
      opacity: 0.85;
      margin-bottom: 20px;
    }

    form {
      width: 100%;
    }

    label {
      font-size: 14px;
      margin-top: 10px;
      display: block;
    }

    input,
    select {
      width: 100%;
      margin-top: 5px;
      padding: 12px;
      border-radius: 10px;
      border: 1px solid var(--input-border);
      background: var(--input-bg);
      color: var(--text);
      outline: none;
      font-size: 15px;
      transition: 0.2s;
    }

    input:focus,
    select:focus {
      border-color: var(--accent);
      box-shadow: 0 0 6px var(--accent);
    }

    hr {
      border: none;
      height: 1px;
      background: var(--border);
      margin: 25px 0;
    }

    button {
      width: 100%;
      background: var(--accent);
      color: #0b0613;
      border: none;
      border-radius: 10px;
      padding: 14px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.25s ease;
      margin-top: 10px;
    }

    button:hover {
      filter: brightness(1.15);
      transform: translateY(-2px);
    }

    .alerta {
      text-align: center;
      background: #ff5e5e21;
      border: 1px solid #ff5e5e;
      padding: 12px;
      border-radius: 10px;
      color: #ff7b7b;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .btn-voltar {
      display: block;
      text-align: center;
      background: #3a4b6a;
      color: white;
      padding: 12px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      margin-top: 15px;
      transition: 0.25s ease;
    }

    .btn-voltar:hover {
      background: #4f648c;
      transform: translateY(-2px);
    }

    .btn-cancelar {
  width: 100%;
  background: #3a4b6a;
  color: white;
  border: none;
  border-radius: 10px;
  padding: 14px;
  font-size: 15px;
  font-weight: 700;
  cursor: pointer;
  transition: 0.25s ease;
  margin-top: 10px;
}

.btn-cancelar:hover {
  background: #4f648c;
  transform: translateY(-2px);
}

  </style>
</head>

<body>
  <div class="login-container">
    
    <h2>Finalizar Aluguel: <?= htmlspecialchars($filme['nome_filme']) ?></h2>
    <p>Valor: R$ <?= number_format($filme['valor'], 2, ',', '.') ?></p>

    <?php if ($semEstoque): ?>
      <div class="alerta">🚫 Este filme está sem estoque no momento.</div>

      <a href="filmes_disponiveis.php" class="btn-voltar">⬅ Voltar ao Catálogo</a>
    <?php endif; ?>

    <?php if (!$semEstoque): ?>
    <form action="finalizar_aluguel.php" method="post">
      <input type="hidden" name="id_filme" value="<?= $filme['id_filme'] ?>">
      <input type="hidden" name="endereco_id" value="<?= $id_endereco ?>">

      <label>Rua</label>
      <input type="text" name="rua" required value="<?= htmlspecialchars($end['rua'] ?? '') ?>">

      <label>Número</label>
      <input type="text" name="numero" required value="<?= htmlspecialchars($end['numero'] ?? '') ?>">

      <label>Bairro</label>
      <input type="text" name="bairro" required value="<?= htmlspecialchars($end['bairro'] ?? '') ?>">

      <label>Cidade</label>
      <input type="text" name="cidade" required value="<?= htmlspecialchars($end['cidade'] ?? '') ?>">

      <label>Estado</label>
      <input type="text" name="estado" required value="<?= htmlspecialchars($end['estado'] ?? '') ?>">

      <label>CEP</label>
      <input type="text" name="cep" required value="<?= htmlspecialchars($end['cep'] ?? '') ?>">

      <hr>

      <label>Forma de Pagamento</label>
      <select name="pagamento" required>
        <option value="Cartao de Credito">Cartão de Crédito</option>
        <option value="Cartao de Debito">Cartão de Débito</option>
        <option value="Pix">Pix</option>
        <option value="Boleto">Boleto</option>
        <option value="Presencial">Presencial</option>
      </select>

      <button type="submit">Confirmar e Pagar</button>

<button 
  type="button" 
  class="btn-cancelar"
  onclick="window.location.href='filmes_disponiveis.php'">
  Cancelar e Voltar ao Catálogo
</button>

    </form>
    <?php endif; ?>

  </div>

</body>

</html>
