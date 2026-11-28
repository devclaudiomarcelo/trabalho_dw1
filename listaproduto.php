<?php
$tituloPagina = 'Feira Livre — Listagem de Produtos';
$paginaAtiva = 'lista-produto';

require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-produto.php';
require_once __DIR__ . '/banco-tipoproduto.php';
include __DIR__ . '/cabecalho.php';

$busca = isset($_GET['busca']) ? trim((string) $_GET['busca']) : '';
$filtro_tipo = isset($_GET['filtro_tipo']) && $_GET['filtro_tipo'] !== '' ? (int) $_GET['filtro_tipo'] : '';

$resProdutos = listaProdutos($conexao, $busca, $filtro_tipo);
$resTipos = listaTipos($conexao);
$mapaFotos = mapaFotosPorProdutos($conexao);

$produtos = [];
$validos = 0;
$proximos = 0;
$vencidos = 0;
$fotosJson = [];
$nomesJson = [];

if ($resProdutos) {
    while ($p = mysqli_fetch_assoc($resProdutos)) {
        $idProd = (int) $p['codproduto'];
        $p['fotos'] = $mapaFotos[$idProd] ?? [];
        $p['status'] = calcularStatusValidadePhp($p['datavencimento']);
        $produtos[] = $p;

        $fotosJson[$idProd] = $p['fotos'];
        $nomesJson[$idProd] = $p['nomeproduto'];

        if ($p['status']['codigo'] === 'valido') {
            $validos++;
        } elseif ($p['status']['codigo'] === 'vencido') {
            $vencidos++;
        } else {
            $proximos++;
        }
    }
}
?>

<?php if (isset($_GET['cadastrado']) && $_GET['cadastrado'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Cadastrado!',
    text: <?= json_encode('O produto "' . ($_GET['nome'] ?? '') . '" foi cadastrado com sucesso!', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#15803d'
  });
</script>
<?php } ?>

<?php if (isset($_GET['erro_cadastro']) && $_GET['erro_cadastro'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'error',
    title: 'Erro ao cadastrar!',
    text: <?= json_encode($_GET['msg'] ?? 'Não foi possível cadastrar o produto.', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#dc3545'
  });
</script>
<?php } ?>

<?php if (isset($_GET['alterado']) && $_GET['alterado'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Atualizado!',
    text: <?= json_encode('O produto "' . ($_GET['nome'] ?? '') . '" foi atualizado com sucesso!', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#15803d'
  });
</script>
<?php } ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'error',
    title: 'Erro ao atualizar!',
    text: <?= json_encode($_GET['msg'] ?? 'Não foi possível atualizar o produto.', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#dc3545'
  });
</script>
<?php } ?>

<?php if (isset($_GET['excluido']) && $_GET['excluido'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Excluído!',
    text: 'Produto e fotos vinculadas excluídos com segurança!',
    confirmButtonColor: '#15803d'
  });
</script>
<?php } ?>

<?php if (isset($_GET['erro_excluir']) && $_GET['erro_excluir'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'error',
    title: 'Erro ao excluir!',
    text: 'Não foi possível excluir o produto selecionado.',
    confirmButtonColor: '#dc3545'
  });
</script>
<?php } ?>

<section aria-labelledby="tituloListagem">
  <div class="faixa-cabecalho mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-start gap-3">
        <span class="icone-titulo">
          <i class="bi bi-shop-window" aria-hidden="true"></i>
        </span>
        <div>
          <h1 id="tituloListagem" class="h3 fw-bold titulo-pagina mb-1">Listagem Geral de Produtos</h1>
          <p class="text-muted mb-0">Consulte o estoque, preços em reais, prazos de validade e a galeria de fotos da banca.</p>
        </div>
      </div>
      <a href="produto.php" class="btn btn-feira px-3 py-2">
        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Novo Produto
      </a>
    </div>

    <div class="chips-resumo" aria-label="Resumo rápido de validade">
      <span class="chip-status chip-total">
        <i class="bi bi-box-seam" aria-hidden="true"></i>
        <?= count($produtos) . (count($produtos) === 1 ? ' produto' : ' produtos'); ?>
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

  <!-- Formulário de Filtro e Busca (GET) -->
  <form method="GET" action="listaproduto.php" class="card card-feira mb-3">
    <div class="card-body py-3">
      <div class="row g-2 align-items-end">
        <div class="col-md-5">
          <label for="busca" class="form-label small fw-semibold mb-1">Buscar por nome</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
            <input type="search" id="busca" name="busca" class="form-control" value="<?= htmlspecialchars($busca); ?>" placeholder="Digite o nome do produto...">
          </div>
        </div>
        <div class="col-md-4">
          <label for="filtro_tipo" class="form-label small fw-semibold mb-1">Filtrar por tipo de produto</label>
          <select id="filtro_tipo" name="filtro_tipo" class="form-select">
            <option value="">Todos os tipos</option>
            <?php if ($resTipos) {
                while ($t = mysqli_fetch_assoc($resTipos)) {
                    $sel = ($filtro_tipo !== '' && (int) $filtro_tipo === (int) $t['codtipo']) ? 'selected' : '';
            ?>
              <option value="<?= (int) $t['codtipo']; ?>" <?= $sel; ?>>
                <?= htmlspecialchars($t['nometipo']); ?>
              </option>
            <?php } } ?>
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn btn-feira flex-grow-1">
            <i class="bi bi-funnel me-1" aria-hidden="true"></i>Filtrar
          </button>
          <?php if ($busca !== '' || $filtro_tipo !== '') { ?>
            <a href="listaproduto.php" class="btn btn-outline-secondary">Limpar</a>
          <?php } ?>
        </div>
      </div>
    </div>
  </form>

  <!-- Tabela estilizada com Bootstrap -->
  <div class="card card-feira overflow-hidden">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 tabela-feira">
          <thead>
            <tr>
              <th scope="col">Foto</th>
              <th scope="col">Produto</th>
              <th scope="col">Tipo</th>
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
                <td colspan="8" class="text-center py-5 text-muted">
                  <i class="bi bi-inbox fs-3 d-block mb-2" aria-hidden="true"></i>
                  Nenhum produto encontrado para os critérios pesquisados.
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
                <td data-celula-foto="<?= $idProd; ?>">
                  <?php if ($qtdFotos > 0) { ?>
                    <img
                      src="<?= htmlspecialchars($p['fotos'][0]['caminhofoto']); ?>"
                      alt="Foto de <?= htmlspecialchars($p['nomeproduto']); ?>"
                      class="thumb-produto"
                      onclick="abrirGaleria(<?= $idProd; ?>)"
                    >
                  <?php } else { ?>
                    <div class="sem-foto-box" onclick="abrirGaleria(<?= $idProd; ?>)" title="Abrir galeria para adicionar fotos">
                      <i class="bi bi-image" aria-hidden="true"></i>
                      <span>Sem foto</span>
                    </div>
                  <?php } ?>
                </td>
                <td>
                  <div class="fw-semibold"><?= htmlspecialchars($p['nomeproduto']); ?></div>
                  <button
                    type="button"
                    class="btn btn-link btn-sm p-0 text-decoration-none link-success"
                    data-contador-fotos="<?= $idProd; ?>"
                    onclick="abrirGaleria(<?= $idProd; ?>)"
                  >
                    <i class="bi bi-images me-1" aria-hidden="true"></i><?= $qtdFotos . ($qtdFotos === 1 ? ' foto' : ' fotos'); ?>
                  </button>
                </td>
                <td>
                  <span class="badge rounded-pill badge-categoria"><?= htmlspecialchars($p['nometipo']); ?></span>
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
                  <div class="btn-group btn-group-sm" role="group" aria-label="Ações de <?= htmlspecialchars($p['nomeproduto']); ?>">
                    <button type="button" class="btn btn-outline-success" onclick="abrirGaleria(<?= $idProd; ?>)" title="Ver galeria de fotos" aria-label="Ver galeria de fotos">
                      <i class="bi bi-images" aria-hidden="true"></i>
                    </button>
                    <a href="editaproduto.php?id=<?= $idProd; ?>" class="btn btn-outline-primary" onclick="confirmarEdicaoProduto(event, this.href)" title="Editar produto" aria-label="Editar produto">
                      <i class="bi bi-pencil" aria-hidden="true"></i>
                    </a>
                    <a
                      href="removeproduto.php?id=<?= $idProd; ?>"
                      class="btn btn-outline-danger"
                      data-btn-excluir-prod="<?= $idProd; ?>"
                      data-qtd-fotos="<?= $qtdFotos; ?>"
                      onclick="confirmarRemocaoProduto(event, this)"
                      title="Excluir produto"
                      aria-label="Excluir produto"
                    >
                      <i class="bi bi-trash" aria-hidden="true"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- Modal de Galeria / Bootstrap Carousel de Múltiplas Fotos (Relação 1:N) -->
<div class="modal fade" id="modalFotos" tabindex="-1" aria-labelledby="modalFotosTitulo" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-success-subtle">
        <h2 class="modal-title h5 fw-bold titulo-pagina" id="modalFotosTitulo">Fotos do Produto</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div id="alertaModalFotos" class="alert d-none" role="alert"></div>

        <div id="containerCarrossel" class="mb-3 d-none">
          <div id="carrosselFotos" class="carousel slide rounded-3 overflow-hidden shadow-sm" data-bs-ride="false">
            <div id="carrosselIndicadores" class="carousel-indicators"></div>
            <div id="carrosselItens" class="carousel-inner"></div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carrosselFotos" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carrosselFotos" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Próxima</span>
            </button>
          </div>
        </div>

        <div id="mensagemSemFotos" class="alert alert-light border text-center d-none">
          <i class="bi bi-camera fs-4 d-block text-muted mb-1" aria-hidden="true"></i>
          Este produto ainda não possui fotos cadastradas. Envie uma imagem abaixo!
        </div>

        <div id="blocoMiniaturas" class="mb-3 d-none">
          <h3 class="h6 fw-bold mb-2">Fotos vinculadas</h3>
          <div id="gradeMiniaturas" class="row g-2"></div>
        </div>

        <hr>
        <form id="formAdicionarFotoModal" novalidate>
          <h3 class="h6 fw-bold mb-2">
            <i class="bi bi-cloud-arrow-up text-success me-1" aria-hidden="true"></i>Adicionar foto a este produto
          </h3>
          <div class="row g-2 align-items-end">
            <div class="col-md-3">
              <label for="modalOrigemFoto" class="form-label small fw-semibold">Origem</label>
              <select id="modalOrigemFoto" class="form-select form-select-sm">
                <option value="arquivo">Upload (pasta fotos/)</option>
                <option value="url">Link / Caminho</option>
              </select>
            </div>
            <div class="col-md-4" id="modalCampoArquivo">
              <label for="modalArquivoFoto" class="form-label small fw-semibold">Imagem *</label>
              <input type="file" id="modalArquivoFoto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="col-md-4 d-none" id="modalCampoUrl">
              <label for="modalUrlFoto" class="form-label small fw-semibold">URL ou fotos/arquivo *</label>
              <input type="text" id="modalUrlFoto" class="form-control form-control-sm" maxlength="255" placeholder="https://... ou fotos/maca.jpg">
            </div>
            <div class="col-md-3">
              <label for="modalDescricaoFoto" class="form-label small fw-semibold">Descrição</label>
              <input type="text" id="modalDescricaoFoto" class="form-control form-control-sm" maxlength="255" placeholder="Opcional">
            </div>
            <div class="col-md-2 d-grid">
              <button type="submit" class="btn btn-feira btn-sm">Enviar</button>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

<script>
window.FOTOS_PRODUTOS = <?= json_encode($fotosJson, JSON_UNESCAPED_UNICODE); ?>;
window.NOMES_PRODUTOS = <?= json_encode($nomesJson, JSON_UNESCAPED_UNICODE); ?>;

function confirmarEdicaoProduto(event, url) {
  event.preventDefault();
  Swal.fire({
    title: 'Deseja editar este produto?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#15803d',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Sim',
    cancelButtonText: 'Não'
  }).then(function (result) {
    if (result.isConfirmed) {
      window.location.href = url;
    }
  });
}

function confirmarRemocaoProduto(event, link) {
  event.preventDefault();
  var qtdFotos = parseInt(link.getAttribute('data-qtd-fotos'), 10) || 0;
  var aviso = qtdFotos > 0
    ? 'Atenção: ' + qtdFotos + ' foto(s) vinculada(s) também serão excluídas permanentemente para evitar registros órfãos.'
    : 'Esta ação não poderá ser desfeita.';

  Swal.fire({
    title: 'Deseja remover este produto?',
    text: aviso,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc3545',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Sim, excluir',
    cancelButtonText: 'Cancelar'
  }).then(function (result) {
    if (result.isConfirmed) {
      window.location.href = link.href;
    }
  });
}
</script>

<?php
$scriptsExtras = ['js/galeria.js'];
include __DIR__ . '/rodape.php';
?>
