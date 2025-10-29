<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

// Verifica se o ID foi enviado e é numérico
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = (int) $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

// Busca a tarefa do usuário logado
$stmt = $conn->prepare('SELECT id, titulo, descricao, status FROM tarefas WHERE id = ? AND usuario_id = ? LIMIT 1');
$stmt->bind_param('ii', $id, $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$tarefa = $result->fetch_assoc();
$stmt->close();

// Se não encontrou, redireciona
if (!$tarefa) {
    header('Location: dashboard.php?erro=notfound');
    exit;
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Editar Tarefa - My Task Manager</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <h1>Editar Tarefa</h1>

    <form action="atualizar_tarefa.php" method="post">
      <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">

      <label for="titulo">Título</label>
      <input type="text" id="titulo" name="titulo" value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required>

      <label for="descricao">Descrição</label>
      <textarea id="descricao" name="descricao"><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>

      <label for="status">Status</label>
      <select id="status" name="status">
        <option value="Pendente" <?php if ($tarefa['status'] === 'Pendente') echo 'selected'; ?>>Pendente</option>
        <option value="Em Andamento" <?php if ($tarefa['status'] === 'Em Andamento') echo 'selected'; ?>>Em Andamento</option>
        <option value="Concluída" <?php if ($tarefa['status'] === 'Concluída') echo 'selected'; ?>>Concluída</option>
      </select>

      <!-- ✅ Botão de salvar adicionado -->
      <button type="submit">Salvar Alterações</button>
    </form>

    <p><a href="dashboard.php">Voltar</a></p>
  </div>
</body>
</html>
