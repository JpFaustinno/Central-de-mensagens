<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mural.php');
    exit;
}

$mensagem = trim($_POST['mensagem'] ?? '');

if ($mensagem === '') {
    flash_set('error', 'Digite uma mensagem antes de publicar.');
    header('Location: mural.php');
    exit;
}

if (strlen($mensagem) > 500) {
    flash_set('error', 'A mensagem deve ter no maximo 500 caracteres.');
    header('Location: mural.php');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO mensagens (id_usuario, mensagem) VALUES (?, ?)');
$stmt->execute([$_SESSION['usuario_id'], $mensagem]);

flash_set('success', 'Mensagem publicada com sucesso!');
header('Location: mural.php');
exit;
