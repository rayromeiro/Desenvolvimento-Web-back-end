<?php
require_once __DIR__ . '/auth.php';

redirecionarSeLogado();

$mensagem = '';
$tipoMensagem = 'danger';
$nome = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim((string) ($_POST['nome'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));

    try {
        $dados = validarCadastroUsuario($_POST);
        $pdo = conectarBanco();

        if (buscarUsuarioPorEmail($pdo, $dados['email']) !== null) {
            $mensagem = 'Já existe um usuário cadastrado com este e-mail.';
        } else {
            registrarUsuario($pdo, $dados['nome'], $dados['email'], $dados['senha']);
            $mensagem = 'Cadastro realizado com sucesso. Faça login para acessar o sistema.';
            $tipoMensagem = 'success';
            $nome = '';
            $email = '';
        }
    } catch (InvalidArgumentException $erro) {
        $mensagem = $erro->getMessage();
    } catch (PDOException $erro) {
        $mensagem = 'Não foi possível concluir o cadastro. Verifique a conexão com o banco de dados.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro | CambioFácil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="row justify-content-center">
            <section class="col-12 col-md-8 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h3 mb-2">Criar conta</h1>
                        <p class="text-secondary mb-4">Cadastre-se para acessar as funcionalidades do sistema.</p>

                        <?php if ($mensagem !== ''): ?>
                            <div class="alert alert-<?= escapar($tipoMensagem) ?>" role="alert">
                                <?= escapar($mensagem) ?>
                            </div>
                        <?php endif; ?>

                        <form method="post" novalidate>
                            <label for="nome" class="form-label">Nome</label>
                            <input class="form-control mb-3" id="nome" name="nome" type="text"
                                   maxlength="100" required autocomplete="name"
                                   value="<?= escapar($nome) ?>">

                            <label for="email" class="form-label">E-mail</label>
                            <input class="form-control mb-3" id="email" name="email" type="email"
                                   maxlength="120" required autocomplete="email"
                                   value="<?= escapar($email) ?>">

                            <label for="senha" class="form-label">Senha</label>
                            <input class="form-control mb-3" id="senha" name="senha" type="password"
                                   minlength="6" required autocomplete="new-password">

                            <label for="confirmacao" class="form-label">Confirmar senha</label>
                            <input class="form-control mb-4" id="confirmacao" name="confirmacao"
                                   type="password" minlength="6" required autocomplete="new-password">

                            <button class="btn btn-primary w-100" type="submit">Cadastrar</button>
                        </form>

                        <p class="mt-3 mb-0 text-center">
                            Já tem conta?
                            <a href="login.php">Entrar</a>
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
