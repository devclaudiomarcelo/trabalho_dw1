<?php
// ============================================================================
// Camada de Persistência / DAO da tabela 'tipoproduto' (banco-tipoproduto.php)
// ============================================================================

// 1. Listar todos os tipos em ordem crescente de código, com total de produtos vinculados
function listaTipos($conexao)
{
    $sql = "SELECT t.codtipo, t.nometipo, COUNT(p.codproduto) AS totalProdutos
            FROM tipoproduto t
            LEFT JOIN produto p ON p.codtipofk = t.codtipo
            GROUP BY t.codtipo, t.nometipo
            ORDER BY t.codtipo ASC";
    return mysqli_query($conexao, $sql);
}

// 2. Verificar se já existe categoria com o mesmo nome (case-insensitive)
function existeTipoComNome($conexao, $nometipo, $ignorarId = 0)
{
    $nometipo = mysqli_real_escape_string($conexao, trim($nometipo));
    $ignorarId = (int) $ignorarId;
    $sql = "SELECT codtipo FROM tipoproduto WHERE LOWER(nometipo) = LOWER('{$nometipo}')";
    if ($ignorarId > 0) {
        $sql .= " AND codtipo <> {$ignorarId}";
    }
    $res = mysqli_query($conexao, $sql);
    return ($res && mysqli_num_rows($res) > 0);
}

// 3. Inserir um novo tipo de produto
function insereTipo($conexao, $nometipo)
{
    $nometipo = mysqli_real_escape_string($conexao, trim($nometipo));
    if (mb_strlen($nometipo) < 2 || mb_strlen($nometipo) > 100) {
        return false;
    }
    try {
        $sql = "INSERT INTO tipoproduto (nometipo) VALUES ('{$nometipo}')";
        return mysqli_query($conexao, $sql);
    } catch (mysqli_sql_exception $e) {
        return false;
    }
}

// 4. Buscar um tipo de produto específico pelo código
function buscaTipo($conexao, $id)
{
    $id = (int) $id;
    $sql = "SELECT t.codtipo, t.nometipo, COUNT(p.codproduto) AS totalProdutos
            FROM tipoproduto t
            LEFT JOIN produto p ON p.codtipofk = t.codtipo
            WHERE t.codtipo = {$id}
            GROUP BY t.codtipo, t.nometipo";
    $resultado = mysqli_query($conexao, $sql);
    return $resultado ? mysqli_fetch_assoc($resultado) : null;
}

// 5. Alterar o nome de um tipo de produto
function alteraTipo($conexao, $id, $nometipo)
{
    $id = (int) $id;
    $nometipo = mysqli_real_escape_string($conexao, trim($nometipo));
    if ($id <= 0 || mb_strlen($nometipo) < 2 || mb_strlen($nometipo) > 100) {
        return false;
    }
    try {
        $sql = "UPDATE tipoproduto SET nometipo = '{$nometipo}' WHERE codtipo = {$id}";
        return mysqli_query($conexao, $sql);
    } catch (mysqli_sql_exception $e) {
        return false;
    }
}

// 6. Contar quantos produtos estão vinculados a uma categoria
function contaProdutosDoTipo($conexao, $id)
{
    $id = (int) $id;
    $sql = "SELECT COUNT(*) AS total FROM produto WHERE codtipofk = {$id}";
    $res = mysqli_query($conexao, $sql);
    $row = $res ? mysqli_fetch_assoc($res) : null;
    return $row ? (int) $row['total'] : 0;
}

// 7. Remover um tipo de produto (respeitando ON DELETE RESTRICT)
function removeTipo($conexao, $id)
{
    $id = (int) $id;
    if ($id <= 0 || contaProdutosDoTipo($conexao, $id) > 0) {
        return false;
    }
    try {
        $sql = "DELETE FROM tipoproduto WHERE codtipo = {$id}";
        return mysqli_query($conexao, $sql);
    } catch (mysqli_sql_exception $e) {
        return false;
    }
}
?>
