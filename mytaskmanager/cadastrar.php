<?php // cadastrar.php ?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Cadastrar - Meu Gerenciador de Tarefas </title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h1>Cadastro</h1>
<form action="processa_cadastro.php" method="post">
<label>Nome</label>
<input type="text" name="nome" required>


<label>Email</label>
<input type="email" name="email" required>


<label>Senha</label>
<input type="password" name="senha" required minlength="6">


<button type="submit">Cadastrar</button>
</form>


<p>Já tem conta? <a href="login.php">Entrar</a></p>
</div>
</body>
</html>