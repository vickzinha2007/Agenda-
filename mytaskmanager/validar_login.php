<?php
// validar_login.php
session_start();
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

if (empty($email) || empty($senha)) {
    header('Location: login.php?erro=1'); // dados incompletos
    exit;
}

// Buscar usuário pelo email
$stmt = $conn->prepare('SELECT id, nome, senha FROM usuarios WHERE email = ? LIMIT 1');
if ($stmt === false) {
    // erro no prepare — redireciona (opcional: log)
    header('Location: login.php?erro=1');
    exit;
}

$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    header('Location: login.php?erro=1'); // usuário não encontrado
    exit;
}

$stmt->bind_result($id, $nome, $senha_hash);
$stmt->fetch();

// Verifica senha
if (password_verify($senha, $senha_hash)) {
    // Login bem-sucedido
    // Regenerar id da sessão para mitigar fixação de sessão
    session_regenerate_id(true);

    $_SESSION['usuario_id'] = $id;
    $_SESSION['usuario_nome'] = $nome;

    $stmt->close();
    header('Location: dashboard.php');
    exit;
} else {
    // senha incorreta
    $stmt->close();
    header('Location: login.php?erro=1');
    exit;
}
