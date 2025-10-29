<?php
// salvar_tarefa.php
require_once 'verifica_login.php';
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$status = trim($_POST['status'] ?? 'Pendente');
$usuario_id = $_SESSION['usuario_id'] ?? null;

// Validação básica
if (empty($titulo) || empty($descricao) || !$usuario_id) {
    header('Location: dashboard.php?erro=1');
    exit;
}

// Lista de status permitidos
$statuses_permitidos = ['Pendente', 'Em Andamento', 'Concluída'];
if (!in_array($status, $statuses_permitidos, true)) {
    $status = 'Pendente';
}

// Inserção segura
$stmt = $conn->prepare("INSERT INTO tarefas (titulo, descricao, status, usuario_id, criado_em) VALUES (?, ?, ?, ?, NOW())");
if (!$stmt) {
    // erro ao preparar
    header('Location: dashboard.php?erro=db');
    exit;
}

$stmt->bind_param('sssi', $titulo, $descricao, $status, $usuario_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header('Location: dashboard.php?sucesso=1');
} else {
    header('Location: dashboard.php?erro=2');
}

$stmt->close();
$conn->close();
exit;
