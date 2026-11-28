<?php
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';
require_once __DIR__ . '/banco-produto.php';

$id = (int) ($_POST['id'] ?? 0);
$nome = trim((string) ($_POST['nomeproduto'] ?? ''));
$codtipofk = (int) ($_POST['codtipofk'] ?? 0);
$quantidade = converterNumeroBrParaFloat($_POST['quantidade'] ?? '');
$valor = converterNumeroBrParaFloat($_POST['valor'] ?? '');
$datavencimento = converterDataParaIso($_POST['datavencimento'] ?? '');

if ($id <= 0 || !buscaProduto($conexao, $id)) {
    header('Location: listaproduto.php?erro=true&msg=' . urlencode('Produto não encontrado.'));
    exit;
}
if (mb_strlen($nome) < 2 || mb_strlen($nome) > 150) {
    header('Location: listaproduto.php?erro=true&msg=' . urlencode('O nome do produto deve ter entre 2 e 150 caracteres.'));
    exit;
}
if ($codtipofk <= 0 || !buscaTipo($conexao, $codtipofk)) {
    header('Location: listaproduto.php?erro=true&msg=' . urlencode('Selecione um tipo de produto válido.'));
    exit;
}
if ($quantidade === null || $quantidade < 0) {
    header('Location: listaproduto.php?erro=true&msg=' . urlencode('Informe uma quantidade válida (maior ou igual a zero).'));
    exit;
}
if ($valor === null || $valor <= 0) {
    header('Location: listaproduto.php?erro=true&msg=' . urlencode('Informe um valor monetário maior que R$ 0,00.'));
    exit;
}
if (!$datavencimento) {
    header('Location: listaproduto.php?erro=true&msg=' . urlencode('Informe uma data de vencimento válida.'));
    exit;
}

$resultadoFotos = processarFotosUploadEUrls();
if (isset($resultadoFotos['erro'])) {
    header('Location: listaproduto.php?erro=true&msg=' . urlencode($resultadoFotos['erro']));
    exit;
}

$descricoesExistentes = $_POST['descricoesExistentes'] ?? [];

mysqli_begin_transaction($conexao);
try {
    if (!alteraProduto($conexao, $id, $nome, $quantidade, $valor, $datavencimento, $codtipofk)) {
        throw new Exception('Erro ao atualizar produto.');
    }

    if (is_array($descricoesExistentes)) {
        foreach ($descricoesExistentes as $codfoto => $desc) {
            atualizaDescricaoFoto($conexao, (int) $codfoto, $id, $desc);
        }
    }

    foreach ($resultadoFotos['fotos'] as $foto) {
        if (!insereFoto($conexao, $foto['descricao'], $foto['caminhofoto'], $id)) {
            throw new Exception('Erro ao adicionar nova foto.');
        }
    }

    mysqli_commit($conexao);
    header('Location: listaproduto.php?alterado=true&nome=' . urlencode($nome));
    exit;
} catch (Exception $e) {
    mysqli_rollback($conexao);
    foreach ($resultadoFotos['arquivosSalvos'] as $arq) {
        removerArquivoFotoLocal($arq);
    }
    header('Location: listaproduto.php?erro=true&msg=' . urlencode('Erro ao atualizar o produto.'));
    exit;
}
?>
