<?php
require_once __DIR__ . '/auth.php';
exigirLogin();
$usuario = usuarioLogado();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
}

$mensagem = '';
$tipoMensagem = 'success';
$registro = null;
$nomesTipos = [
    'conversao' => 'Conversão de moeda',
    'limite' => 'Verificação de limite',
    'lucro' => 'Cálculo de lucro',
];

if ($id === false || $id === null) {
    $mensagem = 'Identificador de operação inválido.';
    $tipoMensagem = 'danger';
} else {
    try {
        $pdo = conectarBanco();
        $stmt = $pdo->prepare('SELECT * FROM operacoes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $registro = $stmt->fetch();

        if (!$registro) {
            $mensagem = 'A operação solicitada não foi encontrada.';
            $tipoMensagem = 'danger';
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $operacao = prepararOperacao($registro['tipo'], $_POST);
            $dados = $operacao['dados'];
            $dados['id'] = $id;
            $sql = 'UPDATE operacoes SET
                tipo = :tipo, moeda = :moeda,
                valor_reais = :valor_reais, taxa_cambio = :taxa_cambio,
                valor_convertido = :valor_convertido, volume_atual = :volume_atual,
                quantidade = :quantidade, limite_diario = :limite_diario,
                aprovada = :aprovada, valor_compra = :valor_compra,
                valor_venda = :valor_venda, lucro = :lucro
                WHERE id = :id';
            $pdo->prepare($sql)->execute($dados);
            $registro = array_merge($registro, $dados);
            $mensagem = $operacao['mensagem'] . ' Registro atualizado com sucesso.';
        }
    } catch (InvalidArgumentException $erro) {
        $mensagem = $erro->getMessage();
        $tipoMensagem = 'danger';
    } catch (PDOException $erro) {
        $mensagem = 'Não foi possível carregar ou atualizar a operação. Verifique a conexão e o banco de dados.';
        $tipoMensagem = 'danger';
    }
}

function valorCampoEdicao(string $campo, string $coluna): string
{
    global $registro;
    $valor = $_POST[$campo] ?? ($registro[$coluna] ?? '');
    return is_scalar($valor) ? (string) $valor : '';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar operação | CambioFácil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <a href="registros.php" class="btn btn-link px-0">&larr; Voltar aos registros</a>
            <div class="d-flex align-items-center gap-2">
                <span class="text-secondary small"><?= escapar($usuario['nome'] ?? '') ?></span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Sair</a>
            </div>
        </div>
        <section class="card" style="max-width: 42rem;">
            <div class="card-body">
                <h1 class="h3 mb-3">Editar operação</h1>
                <?php if ($mensagem !== ''): ?>
                    <div class="alert alert-<?= escapar($tipoMensagem) ?>" role="alert">
                        <?= escapar($mensagem) ?>
                    </div>
                <?php endif; ?>

                <?php if ($registro): ?>
                    <p class="text-secondary">
                        Tipo: <?= escapar($nomesTipos[$registro['tipo']] ?? 'Operação') ?>
                    </p>
                    <form method="post">
                        <input type="hidden" name="id" value="<?= (int) $registro['id'] ?>">

                        <?php if ($registro['tipo'] === 'conversao'): ?>
                            <label for="valorReais" class="form-label">Valor em reais</label>
                            <input class="form-control mb-3" id="valorReais" name="valorReais"
                                   type="number" min="0.01" step="0.01" required
                                   value="<?= escapar(valorCampoEdicao('valorReais', 'valor_reais')) ?>">
                            <label for="taxaCambio" class="form-label">Taxa de câmbio</label>
                            <input class="form-control mb-3" id="taxaCambio" name="taxaCambio"
                                   type="number" min="0.01" step="0.000001" required
                                   value="<?= escapar(valorCampoEdicao('taxaCambio', 'taxa_cambio')) ?>">
                        <?php elseif ($registro['tipo'] === 'limite'): ?>
                            <label for="moeda" class="form-label">Moeda</label>
                            <input class="form-control mb-3" id="moeda" name="moeda"
                                   type="text" maxlength="20" required
                                   value="<?= escapar(valorCampoEdicao('moeda', 'moeda')) ?>">
                            <label for="volumeAtual" class="form-label">Volume já operado</label>
                            <input class="form-control mb-3" id="volumeAtual" name="volumeAtual"
                                   type="number" min="0" step="0.01" required
                                   value="<?= escapar(valorCampoEdicao('volumeAtual', 'volume_atual')) ?>">
                            <label for="quantidade" class="form-label">Quantidade da operação</label>
                            <input class="form-control mb-3" id="quantidade" name="quantidade"
                                   type="number" min="0.01" step="0.01" required
                                   value="<?= escapar(valorCampoEdicao('quantidade', 'quantidade')) ?>">
                            <label for="limiteDiario" class="form-label">Limite diário</label>
                            <input class="form-control mb-3" id="limiteDiario" name="limiteDiario"
                                   type="number" min="0.01" step="0.01" required
                                   value="<?= escapar(valorCampoEdicao('limiteDiario', 'limite_diario')) ?>">
                        <?php else: ?>
                            <label for="valorCompra" class="form-label">Valor de compra por unidade (R$)</label>
                            <input class="form-control mb-3" id="valorCompra" name="valorCompra"
                                   type="number" min="0.01" step="0.01" required
                                   value="<?= escapar(valorCampoEdicao('valorCompra', 'valor_compra')) ?>">
                            <label for="valorVenda" class="form-label">Valor de venda por unidade (R$)</label>
                            <input class="form-control mb-3" id="valorVenda" name="valorVenda"
                                   type="number" min="0.01" step="0.01" required
                                   value="<?= escapar(valorCampoEdicao('valorVenda', 'valor_venda')) ?>">
                            <label for="quantidade" class="form-label">Quantidade</label>
                            <input class="form-control mb-3" id="quantidade" name="quantidade"
                                   type="number" min="0.01" step="0.01" required
                                   value="<?= escapar(valorCampoEdicao('quantidade', 'quantidade')) ?>">
                        <?php endif; ?>

                        <button class="btn btn-primary" type="submit">Salvar alterações</button>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
