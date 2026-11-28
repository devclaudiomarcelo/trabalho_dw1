<?php
$tituloPagina = 'Feira Livre — Editar Tipo de Produto';
$paginaAtiva = 'lista-tipo';

require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';
include __DIR__ . '/cabecalho.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$tipo = $id > 0 ? buscaTipo($conexao, $id) : null;
?>

<section aria-labelledby="tituloEditaTipo">
  <div class="faixa-cabecalho mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-start gap-3">
        <span class="icone-titulo">
          <i class="bi bi-pencil-square" aria-hidden="true"></i>
        </span>
        <div>
          <h1 id="tituloEditaTipo" class="h3 fw-bold titulo-pagina mb-1">
            <?= $tipo ? 'Editar Categoria #' . (int) $tipo['codtipo'] : 'Editar Categoria'; ?>
          </h1>
          <p class="text-muted mb-0">Atualize o nome do tipo de produto selecionado.</p>
        </div>
      </div>
      <a href="listatipoproduto.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Voltar para Tipos
      </a>
    </div>
  </div>

  <?php if (!$tipo) { ?>
    <div class="alert alert-danger">
      Categoria não encontrada. <a href="listatipoproduto.php" class="alert-link">Voltar para a listagem</a>.
    </div>
  <?php } else { ?>
    <div class="card card-feira">
      <div class="card-body p-4">
        <form id="formEditaTipo" action="atualizatipoproduto.php" method="POST" novalidate>
          <input type="hidden" name="id" value="<?= (int) $tipo['codtipo']; ?>">

          <div class="mb-3">
            <label for="nometipo" class="form-label fw-semibold">Nome da Categoria *</label>
            <input type="text" class="form-control" id="nometipo" name="nometipo" maxlength="100" value="<?= htmlspecialchars($tipo['nometipo']); ?>" required>
            <div class="invalid-feedback" id="erroNometipo">Informe um nome válido (entre 2 e 100 caracteres).</div>
          </div>

          <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-feira px-4">
              <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Atualizar
            </button>
            <a href="listatipoproduto.php" class="btn btn-outline-secondary">Voltar</a>
          </div>
        </form>
      </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
      var form = document.getElementById('formEditaTipo');
      var inputNome = document.getElementById('nometipo');
      var erroNome = document.getElementById('erroNometipo');

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var nome = inputNome.value.trim();

        if (nome.length < 2 || nome.length > 100) {
          aplicarFeedbackCampo(inputNome, 'Informe um nome entre 2 e 100 caracteres.', erroNome);
          return;
        }
        inputNome.classList.remove('is-invalid');
        inputNome.classList.add('is-valid');

        Swal.fire({
          title: 'Deseja salvar a alteração?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#15803d',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Sim, atualizar',
          cancelButtonText: 'Cancelar'
        }).then(function (result) {
          if (result.isConfirmed) {
            form.submit();
          }
        });
      });
    });
    </script>
  <?php } ?>
</section>

<?php include __DIR__ . '/rodape.php'; ?>
