<?php
$codtipo = isset($_GET['codtipo']) ? (int) $_GET['codtipo'] : 0;

require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';
require_once __DIR__ . '/banco-produto.php';

$tipo = $codtipo > 0 ? buscaTipo($conexao, $codtipo) : null;
$tituloPagina = $tipo ? 'Feira Livre — ' . $tipo['nometipo'] : 'Feira Livre — Produtos Vinculados';
$paginaAtiva = 'produtos-tipo';

include __DIR__ . '/cabecalho.php';

$produtos = [];
if ($tipo) {
    $resProdutos = listaProdutos($conexao, null, $codtipo);
    $mapaFotos = mapaFotosPorProdutos($conexao);
    if ($resProdutos) {
        while ($p = mysqli_fetch_assoc($resProdutos)) {
            $idProd = (int) $p['codproduto'];
            $p['fotos'] = $mapaFotos[$idProd] ?? [];
            $p['status'] = calcularStatusValidadePhp($p['datavencimento']);
            $produtos[] = $p;
        }
    }
}
?>

<section aria-labelledby="tituloCategoriaProdutos">
  <div class="faixa-cabecalho mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-start gap-3">
        <span class="icone-titulo">
          <i class="bi bi-tag-fill" aria-hidden="true"></i>
        </span>
        <div>
          <h1 id="tituloCategoriaProdutos" class="h3 fw-bold titulo-pagina mb-1">
            <?= $tipo ? 'Produtos Vinculados — ' . htmlspecialchars($tipo['nometipo']) : 'Produtos Vinculados'; ?>
          </h1>
          <p class="text-muted mb-0">
            <?= $tipo ? 'Listagem de todos os produtos cadastrados na categoria #' . (int) $tipo['codtipo'] . ' (' . htmlspecialchars($tipo['nometipo']) . ').' : 'Categoria não encontrada.'; ?>
          </p>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <?php if ($tipo) { ?>
          <a href="produto.php?codtipo=<?= (int) $tipo['codtipo']; ?>" class="btn btn-feira">
            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Novo Produto nesta Categoria
          </a>
        <?php } ?>
        <a href="listatipoproduto.php" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Voltar para Tipos
        </a>
      </div>
    </div>

    <?php if ($tipo) { ?>
      <div class="chips-resumo">
        <span class="chip-status chip-total">
          <i class="bi bi-box-seam" aria-hidden="true"></i>
          <?= count($produtos) . (count($produtos) === 1 ? ' produto vinculado' : ' produtos vinculados'); ?>
        </span>
      </div>
    <?php } ?>
  </div>

  <?php if (!$tipo) { ?>
    <div class="alert alert-danger">
      Categoria inválida ou não encontrada. <a href="listatipoproduto.php" class="alert-link">Voltar para Tipos de Produto</a>.
    </div>
  <?php } else { ?>
    <div class="card card-feira overflow-hidden">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 tabela-feira">
            <thead>
              <tr>
                <th scope="col">Foto</th>
                <th scope="col">Produto</th>
                <th scope="col" class="text-end">Estoque</th>
                <th scope="col" class="text-end">Valor (R$)</th>
                <th scope="col">Vencimento</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-end">Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($produtos)) { ?>
                <tr>
                  <td colspan="7" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-3 d-block mb-2" aria-hidden="true"></i>
                    Nenhum produto vinculado à categoria <strong><?= htmlspecialchars($tipo['nometipo']); ?></strong> até o momento.
                  </td>
                </tr>
              <?php } ?>

              <?php foreach ($produtos as $idx => $p) {
                  $idProd = (int) $p['codproduto'];
                  $qtdFotos = count($p['fotos']);
                  $status = $p['status'];
                  $delayMs = min($idx * 35, 350);
              ?>
                <tr class="linha-animada" style="--delay: <?= $delayMs; ?>ms">
                  <td>
                    <?php if ($qtdFotos > 0) { ?>
                      <img src="<?= htmlspecialchars($p['fotos'][0]['caminhofoto']); ?>" alt="Foto de <?= htmlspecialchars($p['nomeproduto']); ?>" class="thumb-produto">
                    <?php } else { ?>
                      <div class="sem-foto-box">
                        <i class="bi bi-image" aria-hidden="true"></i>
                        <span>Sem foto</span>
                      </div>
                    <?php } ?>
                  </td>
                  <td>
                    <div class="fw-semibold"><?= htmlspecialchars($p['nomeproduto']); ?></div>
                    <small class="text-muted">
                      <i class="bi bi-images me-1" aria-hidden="true"></i><?= $qtdFotos . ($qtdFotos === 1 ? ' foto' : ' fotos'); ?>
                    </small>
                  </td>
                  <td class="text-end valor-tabular fw-semibold"><?= formatarQuantidadePhp($p['quantidade']); ?></td>
                  <td class="text-end preco-destaque"><?= formatarMoedaPhp($p['valor']); ?></td>
                  <td class="valor-tabular"><?= formatarDataBrPhp($p['datavencimento']); ?></td>
                  <td>
                    <span class="badge rounded-pill <?= $status['badgeClasse']; ?>">
                      <i class="bi <?= $status['icone']; ?> me-1" aria-hidden="true"></i><?= htmlspecialchars($status['rotulo']); ?>
                    </span>
                    <small class="d-block text-muted mt-1"><?= htmlspecialchars($status['detalhe']); ?></small>
                  </td>
                  <td class="text-end">
                    <a href="editaproduto.php?id=<?= $idProd; ?>" class="btn btn-outline-primary btn-sm" title="Editar produto">
                      <i class="bi bi-pencil me-1" aria-hidden="true"></i>Editar
                    </a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php } ?>
</section>

<?php include __DIR__ . '/rodape.php'; ?>
