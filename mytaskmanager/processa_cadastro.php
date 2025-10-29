<?php
require_once 'conexao.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: cadastrar.php');
exit;
}


$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$senha = $_POST['senha'];


if (empty($nome) || empty($email) || empty($senha)) {
header('Location: cadastrar.php?erro=1');
exit;
}


// Verifica se email já existe
$stmt = $conn->prepare('SELECT id FROM usuarios WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
$stmt->close();
header('Location: cadastrar.php?erro=2');
exit;
}
$stmt->close();


$senha_hash = password_hash($senha, PASSWORD_DEFAULT);


$stmt = $conn->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $nome, $email, $senha_hash);
if ($stmt->execute()) {
header('Location: login.php?sucesso=1');
} else {
header('Location: cadastrar.php?erro=3');
}
$stmt->close();