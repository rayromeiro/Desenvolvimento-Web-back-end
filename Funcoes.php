<?php

function lerNumero(array $entrada, string $campo, string $nome, bool $aceitaZero = false): float
{
    $valor = filter_var($entrada[$campo] ?? null, FILTER_VALIDATE_FLOAT);

    if ($valor === false || !is_finite($valor) || $valor < 0 || (!$aceitaZero && $valor == 0) || $valor > 999999999) {
        throw new InvalidArgumentException("Informe um valor válido para {$nome}.");
    }

    return $valor;
}

function prepararOperacao(string $tipo, array $entrada): array
{
    $dados = [
        'tipo' => $tipo,
        'moeda' => null,
        'valor_reais' => null,
        'taxa_cambio' => null,
        'valor_convertido' => null,
        'volume_atual' => null,
        'quantidade' => null,
        'limite_diario' => null,
        'aprovada' => null,
        'valor_compra' => null,
        'valor_venda' => null,
        'lucro' => null,
    ];

    switch ($tipo) {
        case 'conversao':
            $dados['valor_reais'] = lerNumero($entrada, 'valorReais', 'o valor em reais');
            $dados['taxa_cambio'] = lerNumero($entrada, 'taxaCambio', 'a taxa de câmbio');
            // A taxa é o preço, em reais, de uma unidade da moeda estrangeira
            $dados['valor_convertido'] = round($dados['valor_reais'] / $dados['taxa_cambio'], 2);
            $mensagem = 'Valor convertido: ' . number_format($dados['valor_convertido'], 2, ',', '.') . '.';
            break;

        case 'limite':
            $moeda = trim((string) ($entrada['moeda'] ?? ''));
            if ($moeda === '' || mb_strlen($moeda) > 30) {
                throw new InvalidArgumentException('Informe a moeda (até 30 caracteres).');
            }
            $dados['moeda'] = $moeda;
            $dados['volume_atual'] = lerNumero($entrada, 'volumeAtual', 'o volume atual', true);
            $dados['quantidade'] = lerNumero($entrada, 'quantidade', 'a quantidade');
            $dados['limite_diario'] = lerNumero($entrada, 'limiteDiario', 'o limite diário');
            $total = round($dados['volume_atual'] + $dados['quantidade'], 2);
            $dados['aprovada'] = $total <= round($dados['limite_diario'], 2) ? 1 : 0;
            $mensagem = $dados['aprovada'] === 1 ? 'Operação aprovada.' : 'Limite diário excedido.';
            break;

        case 'lucro':
            $dados['valor_compra'] = lerNumero($entrada, 'valorCompra', 'o valor de compra');
            $dados['valor_venda'] = lerNumero($entrada, 'valorVenda', 'o valor de venda');
            $dados['quantidade'] = lerNumero($entrada, 'quantidade', 'a quantidade');
            $dados['lucro'] = round(($dados['valor_venda'] - $dados['valor_compra']) * $dados['quantidade'], 2);
            $mensagem = 'Lucro: R$ ' . number_format($dados['lucro'], 2, ',', '.') . '.';
            break;

        default:
            throw new InvalidArgumentException('Tipo de operação inválido.');
    }

    return ['dados' => $dados, 'mensagem' => $mensagem];
}
