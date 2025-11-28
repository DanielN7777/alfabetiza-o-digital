<?php
session_start();
require "conf.php";

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE usuario = ?";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    echo "Erro ao preparar SQL: " . $mysqli->error;
    exit;
}

$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    if (password_verify($senha, $row['senha'])) {
        // cria sessão
        $_SESSION['usuario'] = $row['usuario'];
        header("Location: index.php");
        exit;
    } else {
        echo "Senha incorreta!";
    }
} else {
    echo "Usuário não encontrado!";
}
?>