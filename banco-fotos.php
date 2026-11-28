<?php
// ============================================================================
// Camada de Persistência / DAO da tabela 'fotos' (banco-fotos.php)
// Gerencia múltiplos uploads na pasta fotos/, links/caminhos e exclusão segura
// ============================================================================

define('DIR_FOTOS', __DIR__ . '/fotos');
define('TAMANHO_MAX_FOTO', 5 * 1024 * 1024); // 5 MB

// 1. Listar todas as fotos vinculadas a um produto específico (Relação 1:N)
function listaFotosPorProduto($conexao, $codproduto)
{
    $codproduto = (int) $codproduto;
    $sql = "SELECT codfoto, descricao, caminhofoto, codprodutofk
            FROM fotos
            WHERE codprodutofk = {$codproduto}
            ORDER BY codfoto ASC";
    $res = mysqli_query($conexao, $sql);
    $fotos = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $fotos[] = $row;
        }
    }
    return $fotos;
}

// 2. Retornar um mapa [codproduto => [fotos...]] para listagens eficientes
function mapaFotosPorProdutos($conexao)
{
    $sql = "SELECT codfoto, descricao, caminhofoto, codprodutofk
            FROM fotos
            ORDER BY codfoto ASC";
    $res = mysqli_query($conexao, $sql);
    $mapa = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $idProd = (int) $row['codprodutofk'];
            $mapa[$idProd][] = $row;
        }
    }
    return $mapa;
}

// 3. Buscar foto específica pelo código
function buscaFoto($conexao, $codfoto)
{
    $codfoto = (int) $codfoto;
    $sql = "SELECT codfoto, descricao, caminhofoto, codprodutofk
            FROM fotos
            WHERE codfoto = {$codfoto}";
    $res = mysqli_query($conexao, $sql);
    return $res ? mysqli_fetch_assoc($res) : null;
}

// 4. Inserir uma foto vinculada a um produto
function insereFoto($conexao, $descricao, $caminhofoto, $codprodutofk)
{
    $codprodutofk = (int) $codprodutofk;
    $caminhofoto = mysqli_real_escape_string($conexao, trim($caminhofoto));
    $descLimpa = trim((string) $descricao);
    $valorDesc = $descLimpa !== ''
        ? "'" . mysqli_real_escape_string($conexao, mb_substr($descLimpa, 0, 255)) . "'"
        : "NULL";

    $sql = "INSERT INTO fotos (descricao, caminhofoto, codprodutofk)
            VALUES ({$valorDesc}, '{$caminhofoto}', {$codprodutofk})";
    return mysqli_query($conexao, $sql);
}

// 5. Atualizar a descrição de uma foto já vinculada
function atualizaDescricaoFoto($conexao, $codfoto, $codprodutofk, $descricao)
{
    $codfoto = (int) $codfoto;
    $codprodutofk = (int) $codprodutofk;
    $descLimpa = trim((string) $descricao);
    $valorDesc = $descLimpa !== ''
        ? "'" . mysqli_real_escape_string($conexao, mb_substr($descLimpa, 0, 255)) . "'"
        : "NULL";

    $sql = "UPDATE fotos SET descricao = {$valorDesc}
            WHERE codfoto = {$codfoto} AND codprodutofk = {$codprodutofk}";
    return mysqli_query($conexao, $sql);
}

// 6. Apagar do disco apenas arquivos criados por upload na pasta fotos/
function removerArquivoFotoLocal($caminhoFoto)
{
    if (!is_string($caminhoFoto) || strpos($caminhoFoto, 'fotos/foto_') !== 0) {
        return;
    }
    $arquivoFisico = DIR_FOTOS . '/' . basename($caminhoFoto);
    if (is_file($arquivoFisico)) {
        @unlink($arquivoFisico);
    }
}

// 7. Excluir uma foto individual (banco + arquivo físico em fotos/)
function removeFoto($conexao, $codfoto)
{
    $foto = buscaFoto($conexao, $codfoto);
    if (!$foto) {
        return false;
    }
    $id = (int) $codfoto;
    $ok = mysqli_query($conexao, "DELETE FROM fotos WHERE codfoto = {$id}");
    if ($ok) {
        removerArquivoFotoLocal($foto['caminhofoto']);
    }
    return $ok;
}

// 8. Excluir todas as fotos vinculadas a um produto (Exclusão Segura)
function removeFotosDoProduto($conexao, $codproduto)
{
    $fotos = listaFotosPorProduto($conexao, $codproduto);
    $codproduto = (int) $codproduto;
    $ok = mysqli_query($conexao, "DELETE FROM fotos WHERE codprodutofk = {$codproduto}");
    if ($ok) {
        foreach ($fotos as $foto) {
            removerArquivoFotoLocal($foto['caminhofoto']);
        }
    }
    return $ok;
}

// 9. Validar caminho/URL informado manualmente (http(s):// ou fotos/arquivo)
function ehCaminhoFotoExternoValido($caminho)
{
    if ($caminho === '' || mb_strlen($caminho) > 255) {
        return false;
    }
    if (preg_match('/^https?:\/\/.+/i', $caminho)) {
        return true;
    }
    return (bool) preg_match('/^fotos\/[a-zA-Z0-9._-]+$/', $caminho);
}

// 10. Processar uploads ($_FILES['imagens']) e links/caminhos ($_POST['urlsFotos'])
function processarFotosUploadEUrls()
{
    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $mimesPermitidos = ['image/jpeg', 'image/png', 'image/webp'];

    $fotos = [];
    $arquivosSalvos = [];

    $limparSalvos = function () use (&$arquivosSalvos) {
        foreach ($arquivosSalvos as $caminho) {
            removerArquivoFotoLocal($caminho);
        }
    };

    // Processa arquivos enviados por upload
    if (isset($_FILES['imagens']) && isset($_FILES['imagens']['name'])) {
        $nomes = is_array($_FILES['imagens']['name']) ? $_FILES['imagens']['name'] : [$_FILES['imagens']['name']];
        $tmpNomes = is_array($_FILES['imagens']['tmp_name']) ? $_FILES['imagens']['tmp_name'] : [$_FILES['imagens']['tmp_name']];
        $erros = is_array($_FILES['imagens']['error']) ? $_FILES['imagens']['error'] : [$_FILES['imagens']['error']];
        $tamanhos = is_array($_FILES['imagens']['size']) ? $_FILES['imagens']['size'] : [$_FILES['imagens']['size']];

        $descricoesArquivos = $_POST['imagensDescricoes'] ?? [];
        if (is_string($descricoesArquivos)) {
            $descricoesArquivos = json_decode($descricoesArquivos, true) ?: [];
        }
        if (!is_array($descricoesArquivos)) {
            $descricoesArquivos = [];
        }

        if (!is_dir(DIR_FOTOS)) {
            @mkdir(DIR_FOTOS, 0775, true);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        for ($i = 0; $i < count($nomes); $i++) {
            if ($erros[$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($erros[$i] === UPLOAD_ERR_INI_SIZE || $erros[$i] === UPLOAD_ERR_FORM_SIZE) {
                $limparSalvos();
                return ['erro' => 'Uma das imagens excede o limite de tamanho do servidor.'];
            }
            if ($erros[$i] !== UPLOAD_ERR_OK) {
                $limparSalvos();
                return ['erro' => 'Erro ao receber a imagem enviada (código ' . $erros[$i] . ').'];
            }
            if ($tamanhos[$i] > TAMANHO_MAX_FOTO) {
                $limparSalvos();
                return ['erro' => 'Cada imagem pode ter no máximo 5 MB.'];
            }

            $ext = strtolower(pathinfo($nomes[$i], PATHINFO_EXTENSION));
            $mime = $finfo->file($tmpNomes[$i]);
            if (!in_array($ext, $extensoesPermitidas, true) || !in_array($mime, $mimesPermitidos, true)) {
                $limparSalvos();
                return ['erro' => 'Formato inválido. Envie apenas JPG, PNG ou WebP.'];
            }
            if (!is_writable(DIR_FOTOS)) {
                $limparSalvos();
                return ['erro' => 'A pasta fotos/ não tem permissão de escrita pelo servidor Apache.'];
            }

            $descricao = trim((string) ($descricoesArquivos[$i] ?? ''));
            if (mb_strlen($descricao) > 255) {
                $limparSalvos();
                return ['erro' => 'A descrição da foto pode ter no máximo 255 caracteres.'];
            }

            $nomeGerado = 'foto_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destino = DIR_FOTOS . '/' . $nomeGerado;

            if (!move_uploaded_file($tmpNomes[$i], $destino)) {
                $limparSalvos();
                return ['erro' => 'Não foi possível salvar a imagem na pasta fotos/.'];
            }

            $caminhoRelativo = 'fotos/' . $nomeGerado;
            $arquivosSalvos[] = $caminhoRelativo;
            $fotos[] = [
                'caminhofoto' => $caminhoRelativo,
                'descricao' => $descricao,
            ];
        }
    }

    // Processa links/caminhos informados manualmente (suporta array PHP ou JSON)
    $urlsFotos = [];
    if (isset($_POST['urlsFotos']) && is_string($_POST['urlsFotos'])) {
        $decod = json_decode($_POST['urlsFotos'], true);
        if (is_array($decod)) {
            $urlsFotos = $decod;
        }
    } elseif (isset($_POST['urlsCaminho']) && is_array($_POST['urlsCaminho'])) {
        $urlsDesc = is_array($_POST['urlsDescricao'] ?? null) ? $_POST['urlsDescricao'] : [];
        for ($i = 0; $i < count($_POST['urlsCaminho']); $i++) {
            $caminho = trim((string) $_POST['urlsCaminho'][$i]);
            if ($caminho === '') {
                continue;
            }
            $urlsFotos[] = [
                'caminhofoto' => $caminho,
                'descricao' => trim((string) ($urlsDesc[$i] ?? '')),
            ];
        }
    }

    foreach ($urlsFotos as $item) {
        $url = trim((string) ($item['caminhofoto'] ?? ''));
        $descricao = trim((string) ($item['descricao'] ?? ''));
        if (!ehCaminhoFotoExternoValido($url)) {
            $limparSalvos();
            return ['erro' => 'URL ou caminho de foto inválido (use http://, https:// ou fotos/arquivo.jpg).'];
        }
        if (mb_strlen($descricao) > 255) {
            $limparSalvos();
            return ['erro' => 'A descrição da foto pode ter no máximo 255 caracteres.'];
        }
        $fotos[] = [
            'caminhofoto' => $url,
            'descricao' => $descricao,
        ];
    }

    return [
        'fotos' => $fotos,
        'arquivosSalvos' => $arquivosSalvos,
    ];
}
?>
