<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-fotos.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$codfoto = (int) ($_POST['codfoto'] ?? 0);
$foto = buscaFoto($conexao, $codfoto);

if (!$foto) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Foto não encontrada.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (removeFoto($conexao, $codfoto)) {
    $codproduto = (int) $foto['codprodutofk'];
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Foto removida com sucesso!',
        'fotos' => listaFotosPorProduto($conexao, $codproduto),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['sucesso' => false, 'mensagem' => 'Não foi possível excluir a foto.'], JSON_UNESCAPED_UNICODE);
exit;
?>
