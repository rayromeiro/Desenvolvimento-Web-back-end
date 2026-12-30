<?php

require_once __DIR__ . '/Banco.php';

function iniciarSessao(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function usuarioLogado(): ?array
{
    iniciarSessao();

    if (!isset($_SESSION['usuario_id'], $_SESSION['usuario_nome'])) {
        return null;
    }

    return [
        'id' => (int) $_SESSION['usuario_id'],
        'nome' => (string) $_SESSION['usuario_nome'],
        'email' => (string) ($_SESSION['usuario_email'] ?? ''),
    ];
}

function exigirLogin(): void
{
    if (usuarioLogado() === null) {
        header('Location: login.php');
        exit;
    }
}

function redirecionarSeLogado(): void
{
    if (usuarioLogado() !== null) {
        header('Location: index.php');
        exit;
    }
}

function entrarUsuario(array $usuario): void
{
    iniciarSessao();
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $usuario['id'];
    $_SESSION['usuario_nome'] = (string) $usuario['nome'];
    $_SESSION['usuario_email'] = (string) ($usuario['email'] ?? '');
}

function encerrarSessao(): void
{
    iniciarSessao();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function autenticarUsuario(PDO $pdo, string $email, string $senha): ?array
{
    $stmt = $pdo->prepare(
        'SELECT id, nome, email, senha_hash FROM usuarios WHERE email = :email LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
        return null;
    }

    return $usuario;
}

function buscarUsuarioPorEmail(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare('SELECT id, nome, email FROM usuarios WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch();

    return $usuario ?: null;
}

function registrarUsuario(PDO $pdo, string $nome, string $email, string $senha): void
{
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO usuarios (nome, email, senha_hash) VALUES (:nome, :email, :senha_hash)'
    );
    $stmt->execute([
        'nome' => $nome,
        'email' => $email,
        'senha_hash' => $hash,
    ]);
}

function validarCadastroUsuario(array $entrada): array
{
    $nome = trim((string) ($entrada['nome'] ?? ''));
    $email = strtolower(trim((string) ($entrada['email'] ?? '')));
    $senha = (string) ($entrada['senha'] ?? '');
    $confirmacao = (string) ($entrada['confirmacao'] ?? '');

    if ($nome === '' || $email === '' || $senha === '' || $confirmacao === '') {
        throw new InvalidArgumentException('Preencha todos os campos do cadastro.');
    }

    if (mb_strlen($nome) > 100) {
        throw new InvalidArgumentException('O nome deve ter no máximo 100 caracteres.');
    }

    if (mb_strlen($email) > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        throw new InvalidArgumentException('Informe um e-mail válido.');
    }

    if (mb_strlen($senha) < 6) {
        throw new InvalidArgumentException('A senha deve ter pelo menos 6 caracteres.');
    }

    if ($senha !== $confirmacao) {
        throw new InvalidArgumentException('A confirmação de senha não confere.');
    }

    return [
        'nome' => $nome,
        'email' => $email,
        'senha' => $senha,
    ];
}
