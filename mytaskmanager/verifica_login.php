<?php
// verifica_login.php
session_start();

// Se não estiver logado, redireciona para login
if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Opcional: proteção simples contra inatividade (exemplo 30 minutos)
// $timeout_seconds = 1800; // 30 min
// if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_seconds) {
//     session_unset();
//     session_destroy();
//     header('Location: login.php?erro=timeout');
//     exit;
// }
// $_SESSION['last_activity'] = time();
