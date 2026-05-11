<?php
$pageTitle = $pageTitle ?? 'Central de Mensagens';
$flash = flash_get();
$flashClass = null;

if ($flash) {
    $flashClass = $flash['type'] === 'error' ? 'danger' : $flash['type'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
        <div class="container py-2">
            <a class="navbar-brand fw-bold text-primary" href="<?php echo is_logged_in() ? 'mural.php' : 'index.php'; ?>">Central de Mensagens</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <?php if (is_logged_in()): ?>
                        <span class="navbar-text me-lg-2"><?php echo htmlspecialchars(current_user_name()); ?></span>
                        <a class="btn btn-outline-primary btn-sm" href="logout.php">Sair</a>
                    <?php else: ?>
                        <a class="nav-link" href="index.php">Login</a>
                        <a class="btn btn-primary btn-sm" href="cadastro.php">Cadastro</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="container page">
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo htmlspecialchars($flashClass); ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flash['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        <?php endif; ?>
