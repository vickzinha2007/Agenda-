<?php
require_once 'verifica_login.php';
require_once 'conexao.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: dashboard.php');
exit;
}


$titulo = trim($_POST['titulo']);
$descricao = trim($_POST['descricao']);
$usuario_id = $_SESSION['usuario_id'];


if (empty($titulo)) {
header('Location: cadastrar_tarefa.php?erro=1');
exit;
}


$stmt = $conn->prepare('INSERT INTO tarefas (titulo, descricao, status, usuario_id) VALUES (?, ?, "Pendente", ?)');
$stmt->bind_param('ssi', $titulo, $descricao, $usuario_id);
$stmt->execute();
$stmt->close();


header('Location: dashboard.php?sucesso=1');