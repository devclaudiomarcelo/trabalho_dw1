<?php
require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';

$nometipo = trim((string) ($_POST['nometipo'] ?? ''));

if (mb_strlen($nometipo) < 2 || mb_strlen($nometipo) > 100) {
    header('Location: listatipoproduto.php?erro_cadastro=true&msg=' . urlencode('Informe um nome entre 2 e 100 caracteres.'));
    exit;
}

if (existeTipoComNome($conexao, $nometipo)) {
    header('Location: listatipoproduto.php?erro_cadastro=true&msg=' . urlencode('Já existe uma categoria cadastrada com esse nome.'));
    exit;
}

if (insereTipo($conexao, $nometipo)) {
    header('Location: listatipoproduto.php?cadastrado=true&nome=' . urlencode($nometipo));
    exit;
}

header('Location: listatipoproduto.php?erro_cadastro=true&msg=' . urlencode('Erro ao cadastrar a categoria.'));
exit;
?>
