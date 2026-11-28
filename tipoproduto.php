<?php
$tituloPagina = 'Feira Livre — Cadastrar Tipo de Produto';
$paginaAtiva = 'cad-tipo';
include __DIR__ . '/cabecalho.php';
?>

<section aria-labelledby="tituloCadTipo">
  <div class="faixa-cabecalho mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-start gap-3">
        <span class="icone-titulo">
          <i class="bi bi-bookmark-plus-fill" aria-hidden="true"></i>
        </span>
        <div>
          <h1 id="tituloCadTipo" class="h3 fw-bold titulo-pagina mb-1">Cadastro de Tipos de Produto</h1>
          <p class="text-muted mb-0">Adicione uma nova categoria para organizar os produtos da feira livre.</p>
        </div>
      </div>
      <a href="listatipoproduto.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Ver Lista de Tipos
      </a>
    </div>
  </div>

  <div class="card card-feira">
    <div class="card-body p-4">
      <form id="formCadTipo" action="addtipoproduto.php" method="POST" novalidate>
        <div class="mb-3">
          <label for="nometipo" class="form-label fw-semibold">Nome da Categoria *</label>
          <input type="text" class="form-control" id="nometipo" name="nometipo" maxlength="100" placeholder="Ex.: Frutas, Verduras, Laticínios, Legumes..." required>
          <div class="invalid-feedback" id="erroNometipo">Informe um nome válido (entre 2 e 100 caracteres).</div>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <button type="submit" class="btn btn-feira px-4">
            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Cadastrar
          </button>
          <a href="listatipoproduto.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('formCadTipo');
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
      title: 'Deseja adicionar esta categoria?',
      text: 'Categoria: ' + nome,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#15803d',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Sim, cadastrar',
      cancelButtonText: 'Cancelar'
    }).then(function (result) {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
});
</script>

<?php include __DIR__ . '/rodape.php'; ?>
