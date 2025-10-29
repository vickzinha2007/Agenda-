<?php // login.php ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Login - Meu Gerenciador de Tarefas</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h1>Entrar</h1>
<?php if (isset($_GET['sucesso'])): ?>
<div class="notice success">Cadastro realizado com sucesso. Faça login.</div>
<?php endif; ?>
<form action="validar_login.php" method="post">
<label>Email</label>
<input type="email" name="email" required>


<label>Senha</label>
<input type="password" name="senha" required>


<button type="submit">Entrar</button>
</form>


<p>Não tem conta? <a href="cadastrar.php">Cadastre-se</a></p>
</div>
</body>
</html>
