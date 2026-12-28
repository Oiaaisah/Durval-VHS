<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login • Durval VHS</title>
  <link rel="shortcut icon" href="VHS.png">
  <style>
    :root {
      --bg1: #0b1220;
      --bg2: #121a2f;
      --card: rgba(18, 26, 47, 0.8);
      --text: #f5f6fa;
      --muted: #b0b8c5;
      --border: rgba(255, 255, 255, 0.1);

      /* Cores da logo */
      --laranja: #ff914d;
      --rosa: #ff66c4;
      --azul: #0cc0df;
      --verdeagua: #82cbc4;
    }
    #inicio{
      --bg:#0f1724;
      --card:#0b1220;
      --accent:#82cbc4;
      --muted:#94a3b8;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    #login{
      --bg:#0f1724;
      --card:#0b1220;
      --accent:#ff914d;
      --muted:#94a3b8;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  
    }

    #cadastro{
      --bg:#0f1724;
      --card:#0b1220;
      --accent:#ff66c4;
      --muted:#94a3b8;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  
    }

    #sobre{
      --bg:#0f1724;
      --card:#0b1220;
      --accent:#0cc0df;
      --muted:#94a3b8;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      background: linear-gradient(145deg, var(--bg1), var(--bg2));
      color: var(--text);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* ====== HEADER ====== */
    header {
      width: 100%;
      background: rgba(11, 18, 32, 0.9);
      backdrop-filter: blur(8px);
      padding: 14px 5%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4);
      position: fixed;
      top: 0;
      left: 0;
      z-index: 10;
    }

    header img {
      width: 150px;
      height: auto;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 14px;
    }

    nav ul{list-style:none;display:flex;gap:24px;}
    nav a{
      color:#e6eef6;
      text-decoration:none;
      font-weight:500;
      transition:0.2s;
    }
    nav a:hover{color:var(--accent)}

    /* ====== LOGIN ====== */
    .login-container {
      background: var(--card);
      border-radius: 20px;
      padding: 60px 70px;
      width: 450px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
      display: flex;
      flex-direction: column;
      align-items: center;
      backdrop-filter: blur(10px);
      border: 1px solid var(--border);
      margin-top: 200px; /* afastado do topo */
    }

    h2 {
      font-size: 28px;
      font-weight: 700;
      color: var(--laranja);
      margin-bottom: 8px;
    }

    p {
      font-size: 14px;
      color: var(--muted);
      margin-bottom: 28px;
    }

    .alerta-erro {
    width: 100%;
    background: rgba(255, 80, 80, 0.15);
    border-left: 4px solid #ff4d4d;
    border-radius: 10px;
  padding: 12px 18px;
  color: #ffb3b3;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 15px;
  animation: fadeIn 0.4s ease-out;
  backdrop-filter: blur(4px);
}

.alerta-erro i {
  font-size: 18px;
  color: #ff8080;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-6px); }
  to { opacity: 1; transform: translateY(0); }
}


    .input-group {
      position: relative;
      width: 100%;
      margin-bottom: 20px;
    }

    .input-group input {
      width: 100%;
      padding: 12px 14px 12px 42px;
      border-radius: 30px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid var(--border);
      color: var(--text);
      font-size: 15px;
      transition: border-color 0.3s;
      outline: none;
    }

    .input-group input:focus {
      border-color: #60489b;
      background: rgba(255, 255, 255, 0.08);
    }

    .input-group i {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: var(--muted);
      font-size: 18px;
    }

    button {
      width: 100%;
      background: var(--laranja);
      color: #0b1220;
      border: none;
      border-radius: 30px;
      padding: 12px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.25s ease;
      box-shadow: 0 4px 12px rgba(255, 145, 77, 0.4);
      margin-top: 8px;
    }

    button:hover {
      background: #a27dff;
      transform: translateY(-2px);
    }

    .signup-link {
      margin-top: 22px;
      font-size: 14px;
      color: var(--muted);
    }

    .signup-link a {
      color: var(--laranja);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.2s;
    }

    .signup-link a:hover {
      color: var(--rosa);
    }

    footer {
      margin-top: 60px;
      font-size: 13px;
      color: rgba(230, 238, 246, 0.6);
    }
  </style>
</head>

<body>
  <header>
    <h1><img src="LogoSemFundo.png" alt="Logo Durval"></h1>
    <nav>
      <ul>
        <li id="inicio"><a  href="inicio.html">Início</a></li>
        <li id="login"><a   href="login.php">Login</a></li>
        <li  id="cadastro" ><a href="cadastro.html">Cadastrar</a></li>
        <li id="sobre"><a   href="sobre.html">Sobre Nós</a></li>
      </ul>
    </nav>
  </header>

  <div class="login-container">
    <h2>Bem-vindo</h2>
    <p>Entre na sua conta</p>
      <?php if (isset($_GET['erro'])): ?>
<div class="alerta-erro">
   <i class="fa-solid fa-circle-exclamation"></i>
   Credenciais inválidas.
</div>
    <?php endif; ?>


    <form action="processa_login.php" method="POST">
      <div class="input-group">
        <i class="fa-solid fa-user"></i>
        <input type="email" name="email" placeholder="Email" required>
      </div>

      <div class="input-group">
        <i class="fa-solid fa-lock"></i>
        <input type="password" name="senha" placeholder="Senha" required>
      </div>

      <button type="submit">Entrar</button>
    </form>

    <div class="signup-link">
      Não tem conta? <a href="cadastro.html">Cadastre-se</a>
    </div>
  </div>

  <footer>© Durval VHS • 2025</footer>
</body>
</html>
