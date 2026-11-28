<?php
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';
require_once __DIR__ . '/banco-produto.php';

$nome = trim((string) ($_POST['nomeproduto'] ?? ''));
$codtipofk = (int) ($_POST['codtipofk'] ?? 0);
$quantidade = converterNumeroBrParaFloat($_POST['quantidade'] ?? '');
$valor = converterNumeroBrParaFloat($_POST['valor'] ?? '');
$datavencimento = converterDataParaIso($_POST['datavencimento'] ?? '');

if (mb_strlen($nome) < 2 || mb_strlen($nome) > 150) {
    header('Location: listaproduto.php?erro_cadastro=true&msg=' . urlencode('O nome do produto deve ter entre 2 e 150 caracteres.'));
    exit;
}
if ($codtipofk <= 0 || !buscaTipo($conexao, $codtipofk)) {
    header('Location: listaproduto.php?erro_cadastro=true&msg=' . urlencode('Selecione um tipo de produto válido.'));
    exit;
}
if ($quantidade === null || $quantidade < 0) {
    header('Location: listaproduto.php?erro_cadastro=true&msg=' . urlencode('Informe uma quantidade válida (maior ou igual a zero).'));
    exit;
}
if ($valor === null || $valor <= 0) {
    header('Location: listaproduto.php?erro_cadastro=true&msg=' . urlencode('Informe um valor monetário maior que R$ 0,00.'));
    exit;
}
if (!$datavencimento || $datavencimento < date('Y-m-d')) {
    header('Location: listaproduto.php?erro_cadastro=true&msg=' . urlencode('Informe uma data de vencimento válida (igual ou posterior a hoje).'));
    exit;
}

$resultadoFotos = processarFotosUploadEUrls();
if (isset($resultadoFotos['erro'])) {
    header('Location: listaproduto.php?erro_cadastro=true&msg=' . urlencode($resultadoFotos['erro']));
    exit;
}

mysqli_begin_transaction($conexao);
try {
    if (!insereProduto($conexao, $nome, $quantidade, $valor, $datavencimento, $codtipofk)) {
        throw new Exception('Erro ao inserir produto.');
    }
    $codproduto = (int) mysqli_insert_id($conexao);

    foreach ($resultadoFotos['fotos'] as $foto) {
        if (!insereFoto($conexao, $foto['descricao'], $foto['caminhofoto'], $codproduto)) {
            throw new Exception('Erro ao vincular foto.');
        }
    }

    mysqli_commit($conexao);
    header('Location: listaproduto.php?cadastrado=true&nome=' . urlencode($nome));
    exit;
} catch (Exception $e) {
    mysqli_rollback($conexao);
    foreach ($resultadoFotos['arquivosSalvos'] as $arq) {
        removerArquivoFotoLocal($arq);
    }
    header('Location: listaproduto.php?erro_cadastro=true&msg=' . urlencode('Não foi possível cadastrar o produto.'));
    exit;
}
?>
