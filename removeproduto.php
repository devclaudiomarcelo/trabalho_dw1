<?php
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-produto.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0 && removeProduto($conexao, $id)) {
    header('Location: listaproduto.php?excluido=true');
    exit;
}

header('Location: listaproduto.php?erro_excluir=true');
exit;
?>
