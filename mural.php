<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

require_login();

$busca = trim($_GET['busca'] ?? '');
$sql = 'SELECT mensagens.id, mensagens.mensagem, mensagens.data_hora, usuarios.nome, usuarios.id AS id_usuario
        FROM mensagens
        INNER JOIN usuarios ON usuarios.id = mensagens.id_usuario';
$params = [];

if ($busca !== '') {
    $sql .= ' WHERE mensagens.mensagem LIKE ?';
    $params[] = '%' . $busca . '%';
}

$sql .= ' ORDER BY mensagens.data_hora DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$mensagens = $stmt->fetchAll();

$pageTitle = 'Mural Global - Central de Mensagens';
require_once 'includes/header.php';
?>

<section class="mural-header">
    <div>
        <h1>Mural global</h1>
        <p>Mensagens publicadas por todos os usuarios cadastrados.</p>
    </div>
</section>

<section class="card mb-4">
    <div class="card-body">
    <form method="post" action="salvar_mensagem.php">
        <label class="form-label fw-semibold" for="mensagem">Nova mensagem</label>
        <textarea class="form-control" id="mensagem" name="mensagem" rows="4" maxlength="500" required placeholder="Escreva sua mensagem..."></textarea>
        <div class="composer-actions">
            <span id="contador" class="text-muted small">0/500</span>
            <button class="btn btn-primary" type="submit">Publicar</button>
        </div>
    </form>
    </div>
</section>

<section class="card mb-4">
    <div class="card-body">
        <form class="row g-2 align-items-end" method="get" action="mural.php">
            <div class="col-12 col-md">
                <label class="form-label fw-semibold" for="busca">Buscar mensagens</label>
                <input class="form-control" id="busca" name="busca" type="search" value="<?php echo htmlspecialchars($busca); ?>" placeholder="Digite uma palavra da mensagem">
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-outline-primary" type="submit">Buscar</button>
                <?php if ($busca !== ''): ?>
                    <a class="btn btn-outline-secondary" href="mural.php">Limpar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<section class="messages-list" aria-label="Mensagens publicadas">
    <?php if (!$mensagens): ?>
        <div class="card empty-state">
            <div class="card-body text-center p-4">
                <h2 class="h5"><?php echo $busca !== '' ? 'Nenhuma mensagem encontrada' : 'Nenhuma mensagem publicada'; ?></h2>
                <p class="mb-0 text-muted"><?php echo $busca !== '' ? 'Tente buscar por outro termo.' : 'Seja a primeira pessoa a escrever no mural.'; ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php foreach ($mensagens as $mensagem): ?>
        <article class="card message-card">
            <div class="card-body">
            <div class="message-meta">
                <strong><?php echo htmlspecialchars($mensagem['nome']); ?></strong>
                <time datetime="<?php echo htmlspecialchars($mensagem['data_hora']); ?>">
                    <?php echo date('d/m/Y H:i', strtotime($mensagem['data_hora'])); ?>
                </time>
            </div>
            <p><?php echo nl2br(htmlspecialchars($mensagem['mensagem'])); ?></p>

            <?php if ((int) $mensagem['id_usuario'] === (int) $_SESSION['usuario_id']): ?>
                <div class="message-actions">
                    <a class="btn btn-sm btn-outline-primary" href="editar_mensagem.php?id=<?php echo (int) $mensagem['id']; ?>">Editar</a>
                    <form method="post" action="excluir_mensagem.php" data-confirm="Deseja excluir esta mensagem?">
                        <input type="hidden" name="mensagem_id" value="<?php echo (int) $mensagem['id']; ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                    </form>
                </div>
            <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php require_once 'includes/footer.php'; ?>
