<?php
require "conf.php";

$nome = $_POST['nome'];
$usuario = $_POST['usuario'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

// AQUI é a string SQL
$sql = "INSERT INTO usuarios (nome, usuario, senha) VALUES (?, ?, ?)";

// AQUI você prepara a STRING, não o objeto $mysqli
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    echo "Erro ao preparar SQL: " . $mysqli->error;
    exit;
}

$stmt->bind_param("sss", $nome, $usuario, $senha);

if ($stmt->execute()) {
    header("Location: login.html");
    exit;
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}
?>