<?php
require_once 'verifica_login.php';
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Nova Tarefa - Meu gerenciador de tarefas </title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
<h1>Nova Tarefa</h1>
<form action="processa_tarefa.php" method="post">
<label>Título</label>
<input type="text" name="titulo" required>


<label>Descrição</label>
<textarea name="descricao"></textarea>


<button type="submit">Salvar</button>
</form>

<br>
<p><a href="dashboard.php" class="btn-link">Voltar</a></p>

</div>
</body>
</html>