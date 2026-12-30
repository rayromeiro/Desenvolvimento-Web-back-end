<?php
require_once __DIR__ . '/auth.php';
exigirLogin();
$usuario = usuarioLogado();

$mensagem = '';
$tipoMensagem = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $operacao = prepararOperacao('lucro', $_POST);
        inserirOperacao(conectarBanco(), $operacao['dados']);
        $mensagem = $operacao['mensagem'] . ' Registro salvo com sucesso.';
    } catch (InvalidArgumentException $erro) {
        $mensagem = $erro->getMessage();
        $tipoMensagem = 'danger';
    } catch (PDOException $erro) {
        $mensagem = 'Não foi possível salvar a operação. Verifique a conexão e a configuração do banco de dados.';
        $tipoMensagem = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lucro da operação | CambioFácil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <a href="index.php" class="btn btn-link px-0">&larr; Voltar ao menu</a>
            <div class="d-flex align-items-center gap-2">
                <span class="text-secondary small"><?= escapar($usuario['nome'] ?? '') ?></span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Sair</a>
            </div>
        </div>
        <section class="card" style="max-width: 32rem;">
            <div class="card-body">
                <h1 class="h3 mb-3">Lucro da operação</h1>

                <?php if ($mensagem !== ''): ?>
                    <div class="alert alert-<?= htmlspecialchars($tipoMensagem, ENT_QUOTES, 'UTF-8') ?>"
                         role="alert">
                        <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <label for="valorCompra" class="form-label">Valor de compra por unidade (R$)</label>
                    <input class="form-control mb-3" id="valorCompra" name="valorCompra"
                           type="number" min="0.01" step="0.01" required>

                    <label for="valorVenda" class="form-label">Valor de venda por unidade (R$)</label>
                    <input class="form-control mb-3" id="valorVenda" name="valorVenda"
                           type="number" min="0.01" step="0.01" required>

                    <label for="quantidade" class="form-label">Quantidade</label>
                    <input class="form-control mb-3" id="quantidade" name="quantidade"
                           type="number" min="0.01" step="0.01" required>

                    <button class="btn btn-primary" type="submit">Calcular lucro</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
