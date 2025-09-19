<!DOCTYPE html>
<html lang="pt-br">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="css/cadastrar.css">
</head>
<body>
    <header>
</header>
<section>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Tela de Cadastro</title>
  <link rel="stylesheet" href="css/cadastro.css">
</head>
<body>
    
  <main class="card" role="main">
    <header>
      <h1>Faça seu cadastro </h1>
      <p class="lead">Insira seu nome, email e escolha uma senha segura.</p>
    </header>

    <form id="cadastro" method="post" action="aluno.php">
      <div>
        <label for="nome">Nome</label>
        <input id="nome" name="nome" class="input" type="text" placeholder="Seu nome completo" required minlength="2">
        <div class="error" data-for="nome" aria-live="polite"></div>
      </div>

      <div>
        <label for="email">Email</label>
        <input id="email" name="email" class="input" type="email" placeholder="voce@exemplo.com" required>
        <div class="error" data-for="email" aria-live="polite"></div>
      </div>

      <div>
        <label for="senha">Senha</label>
        <input id="senha" name="senha" class="input" type="password" placeholder="Mínimo 6 caracteres" required minlength="6">
        <div class="error" data-for="senha" aria-live="polite"></div>
      </div>

      <div>
        <label for="cpf">CPF</label>
        <input id="cpf" name="cpf" class="input" type="text" placeholder="000.000.000-00" maxlength="14" required>
      </div>

      <div>
        <label for="rm">RM</label>
        <input id="rm" name="rm" class="input" type="number" placeholder="1234" maxlength="4" required>
      </div>

      <div class="row" style="margin-top:6px;">
        <button type="submit" class="btn">Cadastrar</button>
        <button type="button" class="btn secondary" onclick="document.getElementById('cadastro').reset()">Limpar</button>
      </div>

    </form>
  </main>
  
</body>
</html>
 