<?php
$tituloPagina = 'Feira Livre — Cadastrar Produto';
$paginaAtiva = 'cad-produto';

require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-tipoproduto.php';
include __DIR__ . '/cabecalho.php';

$tipos = listaTipos($conexao);
$codtipoPreSelecionado = isset($_GET['codtipo']) ? (int) $_GET['codtipo'] : 0;
?>

<section aria-labelledby="tituloCadastro">
  <div class="faixa-cabecalho mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-start gap-3">
        <span class="icone-titulo">
          <i class="bi bi-plus-lg" aria-hidden="true"></i>
        </span>
        <div>
          <h1 id="tituloCadastro" class="h3 fw-bold titulo-pagina mb-1">Cadastrar Novo Produto</h1>
          <p class="text-muted mb-0">Informe os dados do item da feira e anexe uma ou mais fotos (salvas na pasta <code>fotos/</code>).</p>
        </div>
      </div>
      <a href="listaproduto.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Ver Lista de Produtos
      </a>
    </div>
  </div>

  <div id="alertaPagina" class="alert d-none" role="alert"></div>

  <div class="card card-feira">
    <div class="card-body p-4">
      <form id="formCadProduto" action="addproduto.php" method="POST" enctype="multipart/form-data" novalidate>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="nomeproduto" class="form-label fw-semibold">Nome do Produto *</label>
            <input type="text" class="form-control" id="nomeproduto" name="nomeproduto" maxlength="150" placeholder="Ex.: Morango Bandeja 300g" required>
            <div class="invalid-feedback" id="erroNomeproduto">Informe o nome do produto (2 a 150 caracteres).</div>
          </div>

          <div class="col-md-6">
            <label for="codtipofk" class="form-label fw-semibold">Tipo de Produto *</label>
            <div class="d-flex gap-2">
              <div class="flex-grow-1">
                <select id="codtipofk" class="form-select" name="codtipofk" required>
                  <option value="">Selecione um tipo...</option>
                  <?php if ($tipos) {
                      while ($t = mysqli_fetch_assoc($tipos)) {
                          $sel = ($codtipoPreSelecionado === (int) $t['codtipo']) ? 'selected' : '';
                  ?>
                    <option value="<?= (int) $t['codtipo']; ?>" <?= $sel; ?>>
                      <?= htmlspecialchars($t['nometipo']); ?>
                    </option>
                  <?php } } ?>
                </select>
                <div class="invalid-feedback" id="erroCodtipofk">Selecione o tipo do produto.</div>
              </div>
              <button type="button" class="btn btn-feira text-nowrap align-self-start" onclick="abrirModalNovoTipo('codtipofk')">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Adicionar
              </button>
            </div>
          </div>

          <div class="col-md-4">
            <label for="quantidade" class="form-label fw-semibold">Quantidade em Estoque *</label>
            <input type="text" inputmode="decimal" class="form-control" id="quantidade" name="quantidade" placeholder="Ex.: 15 ou 2,5" required>
            <div class="invalid-feedback" id="erroQuantidade">Informe uma quantidade válida (&ge; 0).</div>
          </div>

          <div class="col-md-4">
            <label for="valor" class="form-label fw-semibold">Valor Unitário (R$) *</label>
            <div class="input-group has-validation">
              <span class="input-group-text">R$</span>
              <input type="text" inputmode="numeric" class="form-control" id="valor" name="valor" placeholder="0,00" required>
              <div class="invalid-feedback" id="erroValor">Informe um valor maior que R$ 0,00.</div>
            </div>
          </div>

          <div class="col-md-4">
            <label for="datavencimento" class="form-label fw-semibold">Data de Vencimento *</label>
            <input type="text" inputmode="numeric" class="form-control" id="datavencimento" name="datavencimento" maxlength="10" placeholder="DD/MM/AAAA" required>
            <div class="invalid-feedback" id="erroDatavencimento">Informe uma data válida no formato DD/MM/AAAA.</div>
          </div>
        </div>

        <!-- Anexação dinâmica de múltiplas fotos (1:N) -->
        <div class="mt-4 p-3 p-md-4 area-fotos-form">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
              <h2 class="h6 fw-bold titulo-pagina mb-0">
                <i class="bi bi-images me-1" aria-hidden="true"></i>Fotos do Produto (Múltiplas Fotos)
              </h2>
              <small class="text-muted">Upload salvo automaticamente em <code>fotos/</code> (JPG, PNG ou WebP até 5 MB) ou link/caminho.</small>
            </div>
            <button type="button" id="btnAdicionarFoto" class="btn btn-outline-success btn-sm fw-semibold">
              <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Adicionar Foto
            </button>
          </div>

          <div id="listaNovasFotos" class="row g-3"></div>
          <p id="textoSemNovasFotos" class="text-muted small mb-0">
            Clique em "Adicionar Foto" para anexar uma ou mais imagens ao produto.
          </p>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
          <button type="submit" id="btnSalvar" class="btn btn-feira px-4">
            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Cadastrar Produto
          </button>
          <a href="listaproduto.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('formCadProduto');
  var inputNome = document.getElementById('nomeproduto');
  var selectTipo = document.getElementById('codtipofk');
  var inputQtd = document.getElementById('quantidade');
  var inputValor = document.getElementById('valor');
  var inputData = document.getElementById('datavencimento');

  inputValor.addEventListener('input', function () {
    inputValor.value = aplicarMascaraMoeda(inputValor.value);
    inputValor.classList.remove('is-invalid');
  });

  inputData.addEventListener('input', function () {
    inputData.value = aplicarMascaraData(inputData.value);
    inputData.classList.remove('is-invalid');
  });

  document.getElementById('btnAdicionarFoto').addEventListener('click', function () {
    adicionarBlocoFoto('listaNovasFotos', 'textoSemNovasFotos');
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    esconderAlerta('alertaPagina');

    var validacao = validarFormularioProduto({
      nomeproduto: inputNome.value,
      codtipofk: selectTipo.value,
      quantidade: inputQtd.value,
      valor: inputValor.value,
      datavencimento: inputData.value
    }, false);

    aplicarFeedbackCampo(inputNome, validacao.erros.nomeproduto, document.getElementById('erroNomeproduto'));
    aplicarFeedbackCampo(selectTipo, validacao.erros.codtipofk, document.getElementById('erroCodtipofk'));
    aplicarFeedbackCampo(inputQtd, validacao.erros.quantidade, document.getElementById('erroQuantidade'));
    aplicarFeedbackCampo(inputValor, validacao.erros.valor, document.getElementById('erroValor'));
    aplicarFeedbackCampo(inputData, validacao.erros.datavencimento, document.getElementById('erroDatavencimento'));

    var fotosOk = validarNovasFotosNoFormulario('listaNovasFotos');

    if (!validacao.valido || !fotosOk) {
      mostrarAlerta('alertaPagina', 'Corrija os campos destacados em vermelho antes de cadastrar.', 'erro');
      return;
    }

    Swal.fire({
      title: 'Deseja cadastrar este produto?',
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

<?php
$scriptsExtras = ['js/fotos.js'];
include __DIR__ . '/rodape.php';
?>
