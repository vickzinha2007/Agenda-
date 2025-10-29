<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

// Verifica se o método é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

// Verifica se todos os campos necessários foram enviados
if (!isset($_POST['id'], $_POST['titulo'], $_POST['descricao'], $_POST['status'])) {
    header('Location: dashboard.php?erro=campos_invalidos');
    exit;
}

$id = (int) $_POST['id'];
$titulo = trim($_POST['titulo']);
$descricao = trim($_POST['descricao']);
$status = trim($_POST['status']);
$usuario_id = $_SESSION['usuario_id'];

// Atualiza a tarefa no banco
$stmt = $conn->prepare('UPDATE tarefas SET titulo = ?, descricao = ?, status = ? WHERE id = ? AND usuario_id = ?');
$stmt->bind_param('sssii', $titulo, $descricao, $status, $id, $usuario_id);

if ($stmt->execute()) {
    // Tudo certo — redireciona com sucesso
    header('Location: dashboard.php?msg=atualizado');
    exit;
} else {
    // Algo deu errado
    header('Location: dashboard.php?erro=nao_atualizado');
    exit;
}

$stmt->close();
$conn->close();
?>
