<?php
require_once __DIR__ . '/auth.php';
exigirLogin();
$usuario = usuarioLogado();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CambioFácil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="mb-1">CambioFácil</h1>
                <p class="text-secondary mb-0">Bem-vindo(a), <?= escapar($usuario['nome'] ?? '') ?>.</p>
            </div>
            <a href="logout.php" class="btn btn-outline-danger">Sair</a>
        </div>

        <p>Escolha uma funcionalidade:</p>
        <nav aria-label="Funcionalidades">
            <ul class="list-group" style="max-width: 32rem;">
                <li class="list-group-item"><a href="conversao.php">Conversão de moeda</a></li>
                <li class="list-group-item"><a href="limite.php">Verificação de limite</a></li>
                <li class="list-group-item"><a href="lucro.php">Cálculo de lucro</a></li>
                <li class="list-group-item"><a href="registros.php">Consultar operações salvas</a></li>
            </ul>
        </nav>
    </main>
</body>
</html>
