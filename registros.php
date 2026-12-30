<?php
require_once __DIR__ . '/auth.php';
exigirLogin();
$usuario = usuarioLogado();

$mensagem = '';
$tipoMensagem = 'success';
$erroBanco = '';
$operacoes = [];
$nomesTipos = [
    'conversao' => 'Conversão de moeda',
    'limite' => 'Verificação de limite',
    'lucro' => 'Cálculo de lucro',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['acao'] ?? '') !== 'excluir') {
        $mensagem = 'Ação inválida.';
        $tipoMensagem = 'danger';
    } else {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($id === false) {
            $mensagem = 'Registro inválido.';
            $tipoMensagem = 'danger';
        } else {
            try {
                $stmt = conectarBanco()->prepare('DELETE FROM operacoes WHERE id = :id');
                $stmt->execute(['id' => $id]);
                $mensagem = $stmt->rowCount() > 0
                    ? 'Registro excluído com sucesso.'
                    : 'O registro não foi encontrado.';
                if ($stmt->rowCount() === 0) {
                    $tipoMensagem = 'warning';
                }
            } catch (PDOException $erro) {
                $mensagem = 'Não foi possível excluir o registro. Verifique a conexão e o banco de dados.';
                $tipoMensagem = 'danger';
            }
        }
    }
}

try {
    $operacoes = conectarBanco()->query(
        'SELECT * FROM operacoes ORDER BY criado_em DESC, id DESC'
    )->fetchAll();
} catch (PDOException $erro) {
    $erroBanco = 'Não foi possível consultar os registros. Importe database.sql e verifique a conexão com o MySQL.';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Operações | CambioFácil</title>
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
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h2 mb-0">Operações salvas</h1>
            <a href="conversao.php" class="btn btn-primary">Nova operação</a>
        </div>

        <?php if ($mensagem !== ''): ?>
            <div class="alert alert-<?= escapar($tipoMensagem) ?>" role="alert">
                <?= escapar($mensagem) ?>
            </div>
        <?php endif; ?>
        <?php if ($erroBanco !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= escapar($erroBanco) ?></div>
        <?php elseif (count($operacoes) === 0): ?>
            <div class="alert alert-info">Ainda não há operações cadastradas.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle bg-white">
                    <thead>
                        <tr>
                            <th scope="col">Data</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Dados</th>
                            <th scope="col">Resultado</th>
                            <th scope="col">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($operacoes as $operacao): ?>
                            <tr>
                                <td><?= escapar(date('d/m/Y H:i', strtotime($operacao['criado_em']))) ?></td>
                                <td><?= escapar($nomesTipos[$operacao['tipo']] ?? 'Operação') ?></td>
                                <td>
                                    <?php if ($operacao['tipo'] === 'conversao'): ?>
                                        R$ <?= number_format((float) $operacao['valor_reais'], 2, ',', '.') ?>
                                        &times; <?= number_format((float) $operacao['taxa_cambio'], 6, ',', '.') ?>
                                    <?php elseif ($operacao['tipo'] === 'limite'): ?>
                                        <?= escapar($operacao['moeda']) ?>:
                                        <?= number_format((float) $operacao['volume_atual'], 2, ',', '.') ?>
                                        + <?= number_format((float) $operacao['quantidade'], 2, ',', '.') ?>
                                        (limite <?= number_format((float) $operacao['limite_diario'], 2, ',', '.') ?>)
                                    <?php else: ?>
                                        Compra R$ <?= number_format((float) $operacao['valor_compra'], 2, ',', '.') ?>,
                                        venda R$ <?= number_format((float) $operacao['valor_venda'], 2, ',', '.') ?>,
                                        quantidade <?= number_format((float) $operacao['quantidade'], 2, ',', '.') ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($operacao['tipo'] === 'conversao'): ?>
                                        <?= number_format((float) $operacao['valor_convertido'], 2, ',', '.') ?>
                                    <?php elseif ($operacao['tipo'] === 'limite'): ?>
                                        <?= (int) $operacao['aprovada'] === 1 ? 'Aprovada' : 'Limite excedido' ?>
                                    <?php else: ?>
                                        R$ <?= number_format((float) $operacao['lucro'], 2, ',', '.') ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="editar.php?id=<?= (int) $operacao['id'] ?>">Editar</a>
                                        <form method="post"
                                              onsubmit="return confirm('Deseja excluir esta operação?');">
                                            <input type="hidden" name="acao" value="excluir">
                                            <input type="hidden" name="id"
                                                   value="<?= (int) $operacao['id'] ?>">
                                            <button class="btn btn-sm btn-outline-danger"
                                                    type="submit">Excluir</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
