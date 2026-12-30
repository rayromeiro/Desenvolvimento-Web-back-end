<?php

require_once __DIR__ . '/Funcoes.php';

function conectarBanco(): PDO
{
    $config = require __DIR__ . '/config.php';

    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4",
        $config['user'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $pdo;
}

function inserirOperacao(PDO $pdo, array $dados): void
{
    $sql = 'INSERT INTO operacoes (
        tipo, moeda, valor_reais, taxa_cambio, valor_convertido,
        volume_atual, quantidade, limite_diario, aprovada,
        valor_compra, valor_venda, lucro
    ) VALUES (
        :tipo, :moeda, :valor_reais, :taxa_cambio, :valor_convertido,
        :volume_atual, :quantidade, :limite_diario, :aprovada,
        :valor_compra, :valor_venda, :lucro
    )';

    $pdo->prepare($sql)->execute($dados);
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
