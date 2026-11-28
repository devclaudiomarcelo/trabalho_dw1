<?php
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';

$id = (int) ($_POST['id'] ?? 0);
$nometipo = trim((string) ($_POST['nometipo'] ?? ''));

if ($id <= 0 || mb_strlen($nometipo) < 2 || mb_strlen($nometipo) > 100) {
    header('Location: listatipoproduto.php?erro=true&msg=' . urlencode('Dados inválidos para atualização.'));
    exit;
}

if (existeTipoComNome($conexao, $nometipo, $id)) {
    header('Location: listatipoproduto.php?erro=true&msg=' . urlencode('Já existe outra categoria cadastrada com esse nome.'));
    exit;
}

if (alteraTipo($conexao, $id, $nometipo)) {
    header('Location: listatipoproduto.php?alterado=true&nome=' . urlencode($nometipo));
    exit;
}

header('Location: listatipoproduto.php?erro=true&msg=' . urlencode('Erro ao atualizar a categoria.'));
exit;
?>
