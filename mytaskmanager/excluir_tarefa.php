<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

// Verifica se o ID foi enviado e é numérico
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: dashboard.php?erro=1');
    exit;
}

$id = (int) $_GET['id'];
$usuario_id = $_SESSION['usuario_id'];

// Verifica se a tarefa pertence ao usuário logado
$check = $conn->prepare('SELECT id FROM tarefas WHERE id = ? AND usuario_id = ?');
$check->bind_param('ii', $id, $usuario_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    // Tarefa não pertence ao usuário ou não existe
    $check->close();
    header('Location: dashboard.php?erro=2');
    exit;
}

$check->close();

// Exclui a tarefa
$stmt = $conn->prepare('DELETE FROM tarefas WHERE id = ? AND usuario_id = ?');
$stmt->bind_param('ii', $id, $usuario_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header('Location: dashboard.php?sucesso=3');
} else {
    header('Location: dashboard.php?erro=3');
}

$stmt->close();
$conn->close();
exit;
?>
