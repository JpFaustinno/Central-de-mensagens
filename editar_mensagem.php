<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

require_login();

$mensagemId = (int) ($_GET['id'] ?? $_POST['mensagem_id'] ?? 0);
$errors = [];
$textoMensagem = '';

if ($mensagemId <= 0) {
    flash_set('error', 'Mensagem invalida.');
    header('Location: mural.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $textoMensagem = trim($_POST['mensagem'] ?? '');

    if ($textoMensagem === '') {
        $errors[] = 'A mensagem nao pode ficar vazia.';
    }

    if (strlen($textoMensagem) > 500) {
        $errors[] = 'A mensagem deve ter no maximo 500 caracteres.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM mensagens WHERE id = ? AND id_usuario = ? LIMIT 1');
        $stmt->execute([$mensagemId, $_SESSION['usuario_id']]);

        if (!$stmt->fetch()) {
            flash_set('error', 'Mensagem nao encontrada ou sem permissao para editar.');
            header('Location: mural.php');
            exit;
        }

        $stmt = $pdo->prepare('UPDATE mensagens SET mensagem = ? WHERE id = ? AND id_usuario = ?');
        $stmt->execute([$textoMensagem, $mensagemId, $_SESSION['usuario_id']]);

        flash_set('success', 'Mensagem atualizada com sucesso!');
        header('Location: mural.php');
        exit;
    }
} else {
    $stmt = $pdo->prepare('SELECT mensagem FROM mensagens WHERE id = ? AND id_usuario = ? LIMIT 1');
    $stmt->execute([$mensagemId, $_SESSION['usuario_id']]);
    $mensagem = $stmt->fetch();

    if (!$mensagem) {
        flash_set('error', 'Mensagem nao encontrada ou sem permissao para editar.');
        header('Location: mural.php');
        exit;
    }

    $textoMensagem = $mensagem['mensagem'];
}

$pageTitle = 'Editar Mensagem - Central de Mensagens';
require_once 'includes/header.php';
?>

<section class="edit-layout">
    <div class="mb-4">
        <h1 class="h2 mb-2">Editar mensagem</h1>
        <p class="text-muted mb-0">Altere o texto da sua propria mensagem.</p>
    </div>

    <form class="card" method="post" action="editar_mensagem.php" novalidate>
        <div class="card-body p-4">
            <?php if ($errors): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars($errors[0]); ?>
                </div>
            <?php endif; ?>

            <input type="hidden" name="mensagem_id" value="<?php echo (int) $mensagemId; ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold" for="mensagem">Mensagem</label>
                <textarea class="form-control <?php echo $errors ? 'is-invalid' : ''; ?>" id="mensagem" name="mensagem" rows="5" maxlength="500" required><?php echo htmlspecialchars($textoMensagem); ?></textarea>
                <?php if ($errors): ?>
                    <div class="invalid-feedback"><?php echo htmlspecialchars($errors[0]); ?></div>
                <?php endif; ?>
                <div class="form-text"><span id="contador">0/500</span></div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">Salvar alteracoes</button>
                <a class="btn btn-outline-secondary" href="mural.php">Cancelar</a>
            </div>
        </div>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
