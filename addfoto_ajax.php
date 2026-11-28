<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-produto.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$codprodutofk = (int) ($_POST['codprodutofk'] ?? 0);
if ($codprodutofk <= 0 || !buscaProduto($conexao, $codprodutofk)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Produto não encontrado.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$resultadoFotos = processarFotosUploadEUrls();
if (isset($resultadoFotos['erro'])) {
    echo json_encode(['sucesso' => false, 'mensagem' => $resultadoFotos['erro']], JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($resultadoFotos['fotos'])) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Selecione uma imagem ou informe uma URL/caminho válido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

mysqli_begin_transaction($conexao);
try {
    foreach ($resultadoFotos['fotos'] as $foto) {
        if (!insereFoto($conexao, $foto['descricao'], $foto['caminhofoto'], $codprodutofk)) {
            throw new Exception('Erro ao gravar foto no banco.');
        }
    }
    mysqli_commit($conexao);
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Foto adicionada com sucesso!',
        'fotos' => listaFotosPorProduto($conexao, $codprodutofk),
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    mysqli_rollback($conexao);
    foreach ($resultadoFotos['arquivosSalvos'] as $arq) {
        removerArquivoFotoLocal($arq);
    }
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar foto no banco de dados.'], JSON_UNESCAPED_UNICODE);
}
exit;
?>
