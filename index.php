<?php
$tituloPagina = 'Feira Livre — Página Principal';
$paginaAtiva = 'principal';

require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-produto.php';
require_once __DIR__ . '/banco-tipoproduto.php';
include __DIR__ . '/cabecalho.php';

$resProdutos = listaProdutos($conexao);
$resTipos = listaTipos($conexao);

$totalProdutos = 0;
$validos = 0;
$proximos = 0;
$vencidos = 0;

if ($resProdutos) {
    while ($p = mysqli_fetch_assoc($resProdutos)) {
        $totalProdutos++;
        $st = calcularStatusValidadePhp($p['datavencimento']);
        if ($st['codigo'] === 'valido') {
            $validos++;
        } elseif ($st['codigo'] === 'vencido') {
            $vencidos++;
        } else {
            $proximos++;
        }
    }
}
$totalTipos = $resTipos ? mysqli_num_rows($resTipos) : 0;
?>

<section aria-labelledby="tituloBoasVindas">
  <div class="faixa-cabecalho mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-start gap-3">
        <span class="icone-titulo">
          <i class="bi bi-basket2-fill" aria-hidden="true"></i>
        </span>
        <div>
          <h1 id="tituloBoasVindas" class="h3 fw-bold titulo-pagina mb-1">Sistema de Gestão para Feira Livre</h1>
          <p class="text-muted mb-0">Controle de estoques, prazos de validade, categorias e galeria com múltiplas fotos por produto.</p>
        </div>
      </div>
      <a href="produto.php" class="btn btn-feira px-3 py-2">
        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Cadastrar Produto
      </a>
    </div>

    <div class="chips-resumo" aria-label="Resumo do estoque atual">
      <span class="chip-status chip-total">
        <i class="bi bi-box-seam" aria-hidden="true"></i>
        <?= $totalProdutos . ($totalProdutos === 1 ? ' produto' : ' produtos'); ?>
      </span>
      <span class="chip-status chip-total">
        <i class="bi bi-tags" aria-hidden="true"></i>
        <?= $totalTipos . ($totalTipos === 1 ? ' categoria' : ' categorias'); ?>
      </span>
      <span class="chip-status chip-ok">
        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
        <?= $validos; ?> no prazo
      </span>
      <span class="chip-status chip-alerta">
        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
        <?= $proximos; ?> próx. vencimento
      </span>
      <span class="chip-status chip-vencido">
        <i class="bi bi-x-octagon-fill" aria-hidden="true"></i>
        <?= $vencidos . ($vencidos === 1 ? ' vencido' : ' vencidos'); ?>
      </span>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <a href="listaproduto.php" class="card card-feira card-atalho h-100">
        <div class="card-body p-4 d-flex align-items-start gap-3">
          <span class="icone-titulo">
            <i class="bi bi-table" aria-hidden="true"></i>
          </span>
          <div>
            <h2 class="h5 fw-bold titulo-pagina mb-1">Listar Produtos</h2>
            <p class="text-muted small mb-0">Visualize o estoque completo, filtre por nome ou categoria, abra o carrossel de fotos e gerencie validades.</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-6">
      <a href="produto.php" class="card card-feira card-atalho h-100">
        <div class="card-body p-4 d-flex align-items-start gap-3">
          <span class="icone-titulo">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
          </span>
          <div>
            <h2 class="h5 fw-bold titulo-pagina mb-1">Cadastrar Produto</h2>
            <p class="text-muted small mb-0">Adicione novos itens com máscaras de moeda e data, validação JavaScript e múltiplas fotos (1:N).</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-6">
      <a href="listatipoproduto.php" class="card card-feira card-atalho h-100">
        <div class="card-body p-4 d-flex align-items-start gap-3">
          <span class="icone-titulo">
            <i class="bi bi-tags-fill" aria-hidden="true"></i>
          </span>
          <div>
            <h2 class="h5 fw-bold titulo-pagina mb-1">Listar Tipos de Produto</h2>
            <p class="text-muted small mb-0">Consulte categorias cadastradas em ordem de código, veja produtos vinculados em nova guia e edite/exclua com segurança.</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-6">
      <a href="tipoproduto.php" class="card card-feira card-atalho h-100">
        <div class="card-body p-4 d-flex align-items-start gap-3">
          <span class="icone-titulo">
            <i class="bi bi-bookmark-plus-fill" aria-hidden="true"></i>
          </span>
          <div>
            <h2 class="h5 fw-bold titulo-pagina mb-1">Cadastrar Tipo de Produto</h2>
            <p class="text-muted small mb-0">Crie novas categorias (ex.: Frutas, Verduras, Legumes, Laticínios) para organizar a banca da feira.</p>
          </div>
        </div>
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/rodape.php'; ?>
