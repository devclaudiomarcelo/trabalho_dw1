<?php
// ============================================================================
// Camada de Persistência / DAO da tabela 'produto' (banco-produto.php)
// Inclui JOIN com tipoproduto, filtros de busca e funções auxiliares de exibição
// ============================================================================

require_once __DIR__ . '/banco-fotos.php';

// 1. Listar produtos com LEFT JOIN em tipoproduto e suporte a filtros de busca e categoria
function listaProdutos($conexao, $busca = null, $filtro_tipo = null)
{
    $sql = "SELECT p.codproduto, p.nomeproduto, p.quantidade, p.valor, p.datavencimento,
                   p.codtipofk, COALESCE(t.nometipo, 'Sem categoria') AS nometipo
            FROM produto p
            LEFT JOIN tipoproduto t ON p.codtipofk = t.codtipo
            WHERE 1=1";

    if (!empty($busca)) {
        $busca = mysqli_real_escape_string($conexao, trim($busca));
        $sql .= " AND p.nomeproduto LIKE '%{$busca}%'";
    }

    if (!empty($filtro_tipo)) {
        $filtro_tipo = (int) $filtro_tipo;
        $sql .= " AND p.codtipofk = {$filtro_tipo}";
    }

    $sql .= " ORDER BY p.codproduto DESC";
    return mysqli_query($conexao, $sql);
}

// 2. Buscar produto específico pelo código
function buscaProduto($conexao, $id)
{
    $id = (int) $id;
    $sql = "SELECT p.codproduto, p.nomeproduto, p.quantidade, p.valor, p.datavencimento,
                   p.codtipofk, COALESCE(t.nometipo, '') AS nometipo
            FROM produto p
            LEFT JOIN tipoproduto t ON p.codtipofk = t.codtipo
            WHERE p.codproduto = {$id}";
    $res = mysqli_query($conexao, $sql);
    return $res ? mysqli_fetch_assoc($res) : null;
}

// 3. Inserir novo produto no banco
function insereProduto($conexao, $nome, $quantidade, $valor, $datavencimento, $codtipofk)
{
    $nome = mysqli_real_escape_string($conexao, trim($nome));
    $quantidade = number_format((float) $quantidade, 2, '.', '');
    $valor = number_format((float) $valor, 2, '.', '');
    $datavencimento = mysqli_real_escape_string($conexao, trim($datavencimento));
    $codtipofk = (int) $codtipofk;

    try {
        $sql = "INSERT INTO produto (nomeproduto, quantidade, valor, datavencimento, codtipofk)
                VALUES ('{$nome}', {$quantidade}, {$valor}, '{$datavencimento}', {$codtipofk})";
        return mysqli_query($conexao, $sql);
    } catch (mysqli_sql_exception $e) {
        return false;
    }
}

// 4. Atualizar dados de um produto existente
function alteraProduto($conexao, $id, $nome, $quantidade, $valor, $datavencimento, $codtipofk)
{
    $id = (int) $id;
    $nome = mysqli_real_escape_string($conexao, trim($nome));
    $quantidade = number_format((float) $quantidade, 2, '.', '');
    $valor = number_format((float) $valor, 2, '.', '');
    $datavencimento = mysqli_real_escape_string($conexao, trim($datavencimento));
    $codtipofk = (int) $codtipofk;

    try {
        $sql = "UPDATE produto
                SET nomeproduto = '{$nome}',
                    quantidade = {$quantidade},
                    valor = {$valor},
                    datavencimento = '{$datavencimento}',
                    codtipofk = {$codtipofk}
                WHERE codproduto = {$id}";
        return mysqli_query($conexao, $sql);
    } catch (mysqli_sql_exception $e) {
        return false;
    }
}

// 5. Exclusão Segura: remove todas as fotos vinculadas (banco + pasta fotos/) e o produto
function removeProduto($conexao, $id)
{
    $id = (int) $id;
    if ($id <= 0) {
        return false;
    }

    mysqli_begin_transaction($conexao);
    try {
        $fotos = listaFotosPorProduto($conexao, $id);
        mysqli_query($conexao, "DELETE FROM fotos WHERE codprodutofk = {$id}");
        $ok = mysqli_query($conexao, "DELETE FROM produto WHERE codproduto = {$id}");
        mysqli_commit($conexao);

        if ($ok) {
            foreach ($fotos as $foto) {
                removerArquivoFotoLocal($foto['caminhofoto']);
            }
        }
        return $ok;
    } catch (mysqli_sql_exception $e) {
        mysqli_rollback($conexao);
        return false;
    }
}

// ----------------------------------------------------------------------------
// Funções auxiliares de conversão, validação e formatação PT-BR
// ----------------------------------------------------------------------------

function converterNumeroBrParaFloat($texto)
{
    $limpo = preg_replace('/[R$\s]/i', '', (string) $texto);
    if ($limpo === '') {
        return null;
    }
    if (strpos($limpo, ',') !== false) {
        $limpo = str_replace('.', '', $limpo);
        $limpo = str_replace(',', '.', $limpo);
    } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $limpo)) {
        $limpo = str_replace('.', '', $limpo);
    }
    if (!preg_match('/^\d+(\.\d{1,2})?$/', $limpo)) {
        return null;
    }
    return round((float) $limpo, 2);
}

function ehDataIsoValida($dataIso)
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', (string) $dataIso, $m)) {
        return false;
    }
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function converterDataParaIso($texto)
{
    $texto = trim((string) $texto);
    if (ehDataIsoValida($texto)) {
        return $texto;
    }
    if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $texto, $m)) {
        $iso = "{$m[3]}-{$m[2]}-{$m[1]}";
        return ehDataIsoValida($iso) ? $iso : null;
    }
    return null;
}

function formatarMoedaPhp($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function formatarValorInputPhp($valor)
{
    return number_format((float) $valor, 2, ',', '.');
}

function formatarQuantidadePhp($valor)
{
    $num = (float) $valor;
    $ehInteiro = (floor($num) == $num);
    return number_format($num, $ehInteiro ? 0 : 2, ',', '.');
}

function formatarQuantidadeInputPhp($valor)
{
    $num = (float) $valor;
    $ehInteiro = (floor($num) == $num);
    return number_format($num, $ehInteiro ? 0 : 2, ',', '');
}

function formatarDataBrPhp($dataIso)
{
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', (string) $dataIso, $m)) {
        return "{$m[3]}/{$m[2]}/{$m[1]}";
    }
    return '';
}

function calcularStatusValidadePhp($dataIso)
{
    if (!ehDataIsoValida($dataIso)) {
        return [
            'codigo' => 'vencido',
            'rotulo' => 'Data inválida',
            'detalhe' => 'Verificar data',
            'badgeClasse' => 'bg-secondary',
            'icone' => 'bi-question-circle-fill',
        ];
    }

    $hoje = new DateTimeImmutable(date('Y-m-d'));
    $venc = new DateTimeImmutable($dataIso);
    $diffDias = (int) $hoje->diff($venc)->format('%r%a');

    if ($diffDias < 0) {
        $atraso = abs($diffDias);
        return [
            'codigo' => 'vencido',
            'rotulo' => 'Vencido',
            'detalhe' => $atraso === 1 ? 'Vencido há 1 dia' : "Vencido há {$atraso} dias",
            'badgeClasse' => 'bg-danger',
            'icone' => 'bi-x-octagon-fill',
        ];
    }
    if ($diffDias === 0) {
        return [
            'codigo' => 'hoje',
            'rotulo' => 'Vence hoje',
            'detalhe' => 'Vence hoje',
            'badgeClasse' => 'bg-warning text-dark',
            'icone' => 'bi-exclamation-triangle-fill',
        ];
    }
    if ($diffDias <= 7) {
        return [
            'codigo' => 'proximo',
            'rotulo' => 'Próx. vencimento',
            'detalhe' => $diffDias === 1 ? 'Vence em 1 dia' : "Vence em {$diffDias} dias",
            'badgeClasse' => 'bg-warning text-dark',
            'icone' => 'bi-exclamation-triangle-fill',
        ];
    }
    return [
        'codigo' => 'valido',
        'rotulo' => 'No prazo',
        'detalhe' => "Vence em {$diffDias} dias",
        'badgeClasse' => 'bg-success',
        'icone' => 'bi-check-circle-fill',
    ];
}
?>
