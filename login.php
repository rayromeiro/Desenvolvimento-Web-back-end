<?php
require_once __DIR__ . '/auth.php';

redirecionarSeLogado();

$mensagem = '';
$tipoMensagem = 'danger';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $senha = (string) ($_POST['senha'] ?? '');

    if ($email === '' || $senha === '') {
        $mensagem = 'Informe e-mail e senha para entrar.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $mensagem = 'Informe um e-mail válido.';
    } else {
        try {
            $usuario = autenticarUsuario(conectarBanco(), $email, $senha);
            if ($usuario === null) {
                $mensagem = 'E-mail ou senha inválidos.';
            } else {
                entrarUsuario($usuario);
                header('Location: index.php');
                exit;
            }
        } catch (PDOException $erro) {
            $mensagem = 'Não foi possível acessar o sistema. Verifique a conexão com o banco de dados.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | CambioFácil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="row justify-content-center">
            <section class="col-12 col-md-8 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-2">CambioFácil</h1>
                        <p class="text-secondary mb-4">Acesse o sistema com seu usuário cadastrado.</p>

                        <?php if ($mensagem !== ''): ?>
                            <div class="alert alert-<?= escapar($tipoMensagem) ?>" role="alert">
                                <?= escapar($mensagem) ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" novalidate>
                            <label for="email" class="form-label">E-mail</label>
                            <input class="form-control mb-3" id="email" name="email" type="email"
                                   maxlength="120" required autocomplete="email"
                                   value="<?= escapar($email) ?>">

                            <label for="senha" class="form-label">Senha</label>
                            <input class="form-control mb-4" id="senha" name="senha" type="password"
                                   required autocomplete="current-password">

                            <button class="btn btn-primary w-100" type="submit">Entrar</button>
                        </form>

                        <p class="mt-3 mb-0 text-center">
                            Não tem cadastro?
                            <a href="cadastro.php">Criar conta</a>
                        </p>
                        <p class="mt-2 mb-0 small text-secondary text-center">
                            Usuário padrão: admin@cambiofacil.local / senha: 123456
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
