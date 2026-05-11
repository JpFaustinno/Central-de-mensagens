<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

redirect_if_logged_in();

$errors = [];
$fieldErrors = [];
$nome = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmar_senha'] ?? '';

    if (strlen($nome) < 3) {
        $fieldErrors['nome'] = 'O nome deve ter pelo menos 3 caracteres.';
        $errors[] = $fieldErrors['nome'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $fieldErrors['email'] = 'Informe um e-mail valido.';
        $errors[] = $fieldErrors['email'];
    }

    if (strlen($senha) < 6) {
        $fieldErrors['senha'] = 'A senha deve ter pelo menos 6 caracteres.';
        $errors[] = $fieldErrors['senha'];
    }

    if ($senha !== $confirmarSenha) {
        $fieldErrors['confirmar_senha'] = 'As senhas nao conferem.';
        $errors[] = $fieldErrors['confirmar_senha'];
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $fieldErrors['email'] = 'Este e-mail ja esta cadastrado.';
            $errors[] = $fieldErrors['email'];
        }
    }

    if (!$errors) {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)');
        $stmt->execute([$nome, $email, $senhaHash]);

        flash_set('success', 'Cadastro criado. Faca login para continuar.');
        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Cadastro - Central de Mensagens';
require_once 'includes/header.php';
?>

<section class="auth-layout">
    <div class="auth-copy">
        <h1>Crie sua conta</h1>
        <p>Seu cadastro libera o acesso ao mural global da turma.</p>
    </div>

    <form class="card form-card" method="post" action="cadastro.php" novalidate>
        <div class="card-body p-4">
        <h2 class="h4 mb-3">Cadastro</h2>

        <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($errors[0]); ?>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label" for="nome">Nome</label>
            <input class="form-control <?php echo isset($fieldErrors['nome']) ? 'is-invalid' : ''; ?>" id="nome" name="nome" type="text" value="<?php echo htmlspecialchars($nome); ?>" required>
            <?php if (isset($fieldErrors['nome'])): ?>
                <div class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors['nome']); ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control <?php echo isset($fieldErrors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" type="email" value="<?php echo htmlspecialchars($email); ?>" required>
            <?php if (isset($fieldErrors['email'])): ?>
                <div class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors['email']); ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="senha">Senha</label>
            <input class="form-control <?php echo isset($fieldErrors['senha']) ? 'is-invalid' : ''; ?>" id="senha" name="senha" type="password" minlength="6" required>
            <div class="<?php echo isset($fieldErrors['senha']) ? 'invalid-feedback' : 'form-text'; ?>">
                A senha deve ter pelo menos 6 caracteres.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="confirmar_senha">Confirmar senha</label>
            <input class="form-control <?php echo isset($fieldErrors['confirmar_senha']) ? 'is-invalid' : ''; ?>" id="confirmar_senha" name="confirmar_senha" type="password" minlength="6" required>
            <?php if (isset($fieldErrors['confirmar_senha'])): ?>
                <div class="invalid-feedback"><?php echo htmlspecialchars($fieldErrors['confirmar_senha']); ?></div>
            <?php endif; ?>
        </div>

        <button class="btn btn-primary w-100" type="submit">Cadastrar</button>
        <p class="form-note">Ja possui conta? <a href="index.php">Entrar agora</a></p>
        </div>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
