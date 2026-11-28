<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nometipo'])) {
    $nometipo = trim((string) $_POST['nometipo']);

    if (mb_strlen($nometipo) < 2 || mb_strlen($nometipo) > 100) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'O nome do tipo de produto deve ter entre 2 e 100 caracteres.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (existeTipoComNome($conexao, $nometipo)) {
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Já existe uma categoria cadastrada com esse nome.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (insereTipo($conexao, $nometipo)) {
        echo json_encode([
            'sucesso' => true,
            'codtipo' => (int) mysqli_insert_id($conexao),
            'nometipo' => $nometipo,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao salvar a categoria no banco de dados.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'sucesso' => false,
    'mensagem' => 'Requisição inválida.',
], JSON_UNESCAPED_UNICODE);
exit;
?>
