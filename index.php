<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

redirect_if_logged_in();

$errors = [];
$fieldErrors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        $errors[] = 'Informe e-mail e senha.';
        if ($email === '') {
            $fieldErrors['email'] = 'Informe seu e-mail.';
        }
        if ($senha === '') {
            $fieldErrors['senha'] = 'Informe sua senha.';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, nome, email, senha_hash FROM usuarios WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            flash_set('success', 'Login realizado com sucesso.');
            header('Location: mural.php');
            exit;
        }

        $errors[] = 'E-mail ou senha incorretos.';
        $fieldErrors['email'] = 'Confira o e-mail informado.';
        $fieldErrors['senha'] = 'Confira a senha informada.';
    }
}

$pageTitle = 'Login - Central de Mensagens';
require_once 'includes/header.php';
?>

<section class="auth-layout">
    <div class="auth-copy">
        <h1>Entre na sua central</h1>
        <p>Acesse o mural global para publicar mensagens e acompanhar o que outros usuarios compartilharam.</p>
    </div>

    <form class="card form-card" method="post" action="index.php" novalidate>
        <div class="card-body p-4">
        <h2 class="h4 mb-3">Login</h2>

        <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($errors[0]); ?>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control <?php echo isset($fieldErrors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" type="email" value="<?php echo htmlspecialchars($email); ?>" required>
            <?php if (isset($fieldErrors['email'])): ?>
                <div class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors['email']); ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="senha">Senha</label>
            <input class="form-control <?php echo isset($fieldErrors['senha']) ? 'is-invalid' : ''; ?>" id="senha" name="senha" type="password" required>
            <?php if (isset($fieldErrors['senha'])): ?>
                <div class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors['senha']); ?></div>
            <?php endif; ?>
        </div>

        <button class="btn btn-primary w-100" type="submit">Entrar</button>
        <p class="form-note">Ainda nao tem conta? <a href="cadastro.php">Criar cadastro</a></p>
        </div>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
