<?php
require_once 'verifica_login.php';
require_once 'conexao.php';
$usuario_id = $_SESSION['usuario_id'];


// buscar tarefas do usuário
$stmt = $conn->prepare('SELECT id, titulo, descricao, status, DATE_FORMAT(data_criacao, "%d/%m/%Y %H:%i") as criada FROM tarefas WHERE usuario_id = ? ORDER BY data_criacao DESC');
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$tarefas = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>


<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Dashboard - My Task Manager</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="topbar">
<h2>My Task Manager</h2>
<div class="user">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?> | <a href="logout.php">Sair</a></div>
</header>


<main class="container">
<section class="actions">
<a class="btn" href="cadastrar_tarefa.php">+ Nova Tarefa</a>
</section>


<section class="tasks">
<?php if (count($tarefas) === 0): ?>
<p>Nenhuma tarefa encontrada. Crie sua primeira tarefa.</p>
<?php else: ?>
<table class="tasks-table">
<thead>
<tr>
<th>Título</th>
<th>Descrição</th>
<th>Status</th>
<th>Criada</th>
<th>Ações</th>
</tr>
</thead>
<tbody>
<?php foreach ($tarefas as $t): ?>
<tr>
<td><?php echo htmlspecialchars($t['titulo']); ?></td>
<td><?php echo nl2br(htmlspecialchars($t['descricao'])); ?></td>
<td><?php echo htmlspecialchars($t['status']); ?></td>
<td><?php echo $t['criada']; ?></td>
<td>
<a href="editar_tarefa.php?id=<?php echo $t['id']; ?>">Editar</a> |
<a href="excluir_tarefa.php?id=<?php echo $t['id']; ?>" onclick="return confirm('Excluir tarefa?');">Excluir</a> |
<?php if ($t['status'] !== 'Concluída'): ?>
<a href="mudar_status.php?id=<?php echo $t['id']; ?>&status=Concluída">Concluir</a> |
<?php endif; ?>
<?php if ($t['status'] !== 'Em Andamento'): ?>
<a href="mudar_status.php?id=<?php echo $t['id']; ?>&status=Em%20Andamento">Em Andamento</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</section>
</main>
</body>
</html>