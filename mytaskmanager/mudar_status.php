<?php
// mudar_status.php
require_once 'verifica_login.php';
require_once 'conexao.php';

// Valida parâmetros
if (!isset($_GET['id']) || !isset($_GET['status']) || !is_numeric($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = (int) $_GET['id'];
$status = trim($_GET['status']);
$usuario_id = $_SESSION['usuario_id'];

// Lista de status permitidos (evita injeção ou status inválidos)
$statuses_permitidos = ['Pendente', 'Em Andamento', 'Concluída'];
if (!in_array($status, $statuses_permitidos, true)) {
    header('Location: dashboard.php');
    exit;
}

// Atualiza apenas se a tarefa pertencer ao usuário logado
$stmt = $conn->prepare('UPDATE tarefas SET status = ? WHERE id = ? AND usuario_id = ?');
if ($stmt === false) {
    // erro na preparação (opcional: logar o erro)
    header('Location: dashboard.php');
    exit;
}

$stmt->bind_param('sii', $status, $id, $usuario_id);
$stmt->execute();
$stmt->close();

header('Location: dashboard.php?sucesso=4');
exit;
