<?php
$tituloPagina = 'Feira Livre — Tipos de Produto';
$paginaAtiva = 'lista-tipo';

require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';
include __DIR__ . '/cabecalho.php';

$resultado = listaTipos($conexao);
$tipos = [];
if ($resultado) {
    while ($row = mysqli_fetch_assoc($resultado)) {
        $tipos[] = $row;
    }
}
?>

<?php if (isset($_GET['cadastrado']) && $_GET['cadastrado'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Cadastrado!',
    text: <?= json_encode('A categoria "' . ($_GET['nome'] ?? '') . '" foi cadastrada com sucesso!', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#15803d'
  });
</script>
<?php } ?>

<?php if (isset($_GET['erro_cadastro']) && $_GET['erro_cadastro'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'error',
    title: 'Erro ao cadastrar!',
    text: <?= json_encode($_GET['msg'] ?? 'Não foi possível cadastrar a categoria.', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#dc3545'
  });
</script>
<?php } ?>

<?php if (isset($_GET['alterado']) && $_GET['alterado'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Atualizado!',
    text: <?= json_encode('A categoria "' . ($_GET['nome'] ?? '') . '" foi atualizada com sucesso!', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#15803d'
  });
</script>
<?php } ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'error',
    title: 'Erro ao atualizar!',
    text: <?= json_encode($_GET['msg'] ?? 'Não foi possível atualizar a categoria.', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#dc3545'
  });
</script>
<?php } ?>

<?php if (isset($_GET['excluido']) && $_GET['excluido'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Excluído!',
    text: 'Categoria excluída com sucesso!',
    confirmButtonColor: '#15803d'
  });
</script>
<?php } ?>

<?php if (isset($_GET['erro_excluir']) && $_GET['erro_excluir'] === 'true') { ?>
<script>
  Swal.fire({
    icon: 'error',
    title: 'Exclusão bloqueada!',
    text: <?= json_encode($_GET['msg'] ?? 'Verifique se há produtos vinculados a esta categoria.', JSON_UNESCAPED_UNICODE); ?>,
    confirmButtonColor: '#dc3545'
  });
</script>
<?php } ?>

<section aria-labelledby="tituloListaTipos">
  <div class="faixa-cabecalho mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-start gap-3">
        <span class="icone-titulo">
          <i class="bi bi-tags-fill" aria-hidden="true"></i>
        </span>
        <div>
          <h1 id="tituloListaTipos" class="h3 fw-bold titulo-pagina mb-1">Gestão de Tipos de Produto</h1>
          <p class="text-muted mb-0">Categorias ordenadas por código. Clique em "Produtos Vinculados" para abrir a lista da categoria em nova guia.</p>
        </div>
      </div>
      <a href="tipoproduto.php" class="btn btn-feira px-3 py-2">
        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Novo Tipo
      </a>
    </div>
  </div>

  <div class="card card-feira overflow-hidden">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 tabela-feira">
          <thead>
            <tr>
              <th scope="col" style="width: 110px;">Cód.</th>
              <th scope="col">Tipo de Produto</th>
              <th scope="col" class="text-center">Produtos Vinculados</th>
              <th scope="col" class="text-end" style="width: 180px;">Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($tipos)) { ?>
              <tr>
                <td colspan="4" class="text-center py-4 text-muted">Nenhuma categoria cadastrada.</td>
              </tr>
            <?php } ?>

            <?php foreach ($tipos as $idx => $tipo) {
                $codtipo = (int) $tipo['codtipo'];
                $total = (int) $tipo['totalProdutos'];
                $delayMs = min($idx * 35, 350);
                $classeBadge = $total > 0
                    ? 'bg-success-subtle text-success-emphasis border border-success-subtle'
                    : 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle';
            ?>
              <tr class="linha-animada" style="--delay: <?= $delayMs; ?>ms">
                <td class="text-muted valor-tabular">#<?= $codtipo; ?></td>
                <td class="fw-semibold"><?= htmlspecialchars($tipo['nometipo']); ?></td>
                <td class="text-center">
                  <a
                    href="produtos_tipo.php?codtipo=<?= $codtipo; ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="badge rounded-pill link-vinculados <?= $classeBadge; ?>"
                    title="Abrir lista de produtos vinculados em nova guia"
                  >
                    <span><?= $total . ($total === 1 ? ' produto' : ' produtos'); ?></span>
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                  </a>
                </td>
                <td class="text-end">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Ações de <?= htmlspecialchars($tipo['nometipo']); ?>">
                    <a href="editatipoproduto.php?id=<?= $codtipo; ?>" class="btn btn-outline-primary" onclick="confirmarEdicaoTipo(event, this.href)" title="Editar" aria-label="Editar">
                      <i class="bi bi-pencil" aria-hidden="true"></i>
                    </a>
                    <a href="removetipoproduto.php?id=<?= $codtipo; ?>" class="btn btn-outline-danger" onclick="confirmarRemocaoTipo(event, this.href)" title="Excluir" aria-label="Excluir">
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

<script>
function confirmarEdicaoTipo(event, url) {
  event.preventDefault();
  Swal.fire({
    title: 'Deseja editar este tipo de produto?',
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

function confirmarRemocaoTipo(event, url) {
  event.preventDefault();
  Swal.fire({
    title: 'Deseja remover este tipo de produto?',
    text: 'Categorias com produtos vinculados são protegidas pela integridade referencial do banco.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc3545',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Sim, excluir',
    cancelButtonText: 'Cancelar'
  }).then(function (result) {
    if (result.isConfirmed) {
      window.location.href = url;
    }
  });
}
</script>

<?php include __DIR__ . '/rodape.php'; ?>
