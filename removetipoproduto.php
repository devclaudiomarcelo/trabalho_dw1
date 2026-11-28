<?php
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';

$id = (int) ($_GET['id'] ?? 0);
$tipo = buscaTipo($conexao, $id);

if (!$tipo) {
    header('Location: listatipoproduto.php?erro_excluir=true&msg=' . urlencode('Categoria não encontrada.'));
    exit;
}

$vinculados = contaProdutosDoTipo($conexao, $id);
if ($vinculados > 0) {
    $msg = 'Não é possível excluir "' . $tipo['nometipo'] . '" porque existem ' . $vinculados . ' produto(s) vinculado(s) a ela.';
    header('Location: listatipoproduto.php?erro_excluir=true&msg=' . urlencode($msg));
    exit;
}

if (removeTipo($conexao, $id)) {
    header('Location: listatipoproduto.php?excluido=true');
    exit;
}

header('Location: listatipoproduto.php?erro_excluir=true&msg=' . urlencode('Erro ao excluir a categoria.'));
exit;
?>
