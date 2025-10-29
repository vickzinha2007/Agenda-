<?php
// conexao.php
$servername = "localhost";
$username = "root"; // ajuste conforme seu ambiente
$password = ""; // ajuste conforme seu ambiente
$dbname = "mytaskmanager";


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
die("Falha na conexão: " . $conn->connect_error);
}
// definir charset
$conn->set_charset('utf8mb4');