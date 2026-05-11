<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mural.php');
    exit;
}

$mensagemId = (int) ($_POST['mensagem_id'] ?? 0);

if ($mensagemId <= 0) {
    flash_set('error', 'Mensagem invalida.');
    header('Location: mural.php');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM mensagens WHERE id = ? AND id_usuario = ?');
$stmt->execute([$mensagemId, $_SESSION['usuario_id']]);

flash_set('success', 'Mensagem excluida.');
header('Location: mural.php');
exit;
