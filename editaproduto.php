<?php
$tituloPagina = 'Feira Livre — Editar Produto';
$paginaAtiva = 'lista-produto';

require_once __DIR__ . '/conecta.php';
require_once __DIR__ . '/banco-produto.php';
require_once __DIR__ . '/banco-tipoproduto.php';
include __DIR__ . '/cabecalho.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$produto = $id > 0 ? buscaProduto($conexao, $id) : null;
$tipos = listaTipos($conexao);
$fotos = $produto ? listaFotosPorProduto($conexao, $id) : [];
$statusAtual = $produto ? calcularStatusValidadePhp($produto['datavencimento']) : null;
?>

<section aria-labelledby="tituloEdicao">
  <div class="faixa-cabecalho mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-start gap-3">
        <span class="icone-titulo">
          <i class="bi bi-pencil-square" aria-hidden="true"></i>
        </span>
        <div>
          <h1 id="tituloEdicao" class="h3 fw-bold titulo-pagina mb-1">
            <?= $produto ? 'Editar Produto #' . (int) $produto['codproduto'] : 'Editar Produto'; ?>
          </h1>
          <p class="text-muted mb-0">Altere as informações do produto, gerencie fotos existentes ou adicione novas fotos.</p>
        </div>
      </div>
      <a href="listaproduto.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Voltar para a Listagem
      </a>
    </div>
  </div>

  <div id="alertaPagina" class="alert d-none" role="alert"></div>

  <?php if (!$produto) { ?>
    <div class="alert alert-danger">
      Produto não encontrado. <a href="listaproduto.php" class="alert-link">Voltar para a listagem de produtos</a>.
    </div>
  <?php } else { ?>
    <div class="card card-feira">
      <div class="card-body p-4">
        <form id="formEditaProduto" action="atualizaproduto.php" method="POST" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="id" value="<?= (int) $produto['codproduto']; ?>">

          <div class="row g-3">
            <div class="col-md-6">
              <label for="nomeproduto" class="form-label fw-semibold">Nome do Produto *</label>
              <input type="text" class="form-control" id="nomeproduto" name="nomeproduto" maxlength="150" value="<?= htmlspecialchars($produto['nomeproduto']); ?>" required>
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
                            $sel = ((int) $t['codtipo'] === (int) $produto['codtipofk']) ? 'selected' : '';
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
              <input type="text" inputmode="decimal" class="form-control" id="quantidade" name="quantidade" value="<?= htmlspecialchars(formatarQuantidadeInputPhp($produto['quantidade'])); ?>" required>
              <div class="invalid-feedback" id="erroQuantidade">Informe uma quantidade válida (&ge; 0).</div>
            </div>

            <div class="col-md-4">
              <label for="valor" class="form-label fw-semibold">Valor Unitário (R$) *</label>
              <div class="input-group has-validation">
                <span class="input-group-text">R$</span>
                <input type="text" inputmode="numeric" class="form-control" id="valor" name="valor" value="<?= htmlspecialchars(formatarValorInputPhp($produto['valor'])); ?>" required>
                <div class="invalid-feedback" id="erroValor">Informe um valor maior que R$ 0,00.</div>
              </div>
            </div>

            <div class="col-md-4">
              <label for="datavencimento" class="form-label fw-semibold">Data de Vencimento *</label>
              <input type="text" inputmode="numeric" class="form-control" id="datavencimento" name="datavencimento" maxlength="10" placeholder="DD/MM/AAAA" value="<?= htmlspecialchars(formatarDataBrPhp($produto['datavencimento'])); ?>" required>
              <div class="invalid-feedback" id="erroDatavencimento">Informe uma data válida no formato DD/MM/AAAA.</div>
              <div id="avisoVencido" class="form-text text-warning-emphasis <?= ($statusAtual && $statusAtual['codigo'] === 'vencido') ? '' : 'd-none'; ?>">
                <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
                Atenção: esta data é anterior a hoje; o produto será exibido como Vencido.
              </div>
            </div>
          </div>

          <!-- Fotos já cadastradas -->
          <div class="mt-4">
            <h2 class="h6 fw-bold titulo-pagina mb-2">
              <i class="bi bi-collection me-1" aria-hidden="true"></i>Fotos já cadastradas
            </h2>
            <div id="listaFotosExistentes" class="row g-3">
              <?php foreach ($fotos as $foto) { ?>
                <div class="col-md-6 col-lg-4" data-foto-item="<?= (int) $foto['codfoto']; ?>">
                  <div class="card card-foto-item h-100">
                    <div class="card-body p-2 d-flex flex-column gap-2">
                      <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-secondary-subtle text-secondary-emphasis">Foto #<?= (int) $foto['codfoto']; ?></span>
                        <button
                          type="button"
                          class="btn btn-outline-danger btn-sm py-0 px-2"
                          onclick="excluirFotoExistente(<?= (int) $foto['codfoto']; ?>)"
                          title="Excluir foto"
                          aria-label="Excluir foto <?= (int) $foto['codfoto']; ?>"
                        >
                          <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                      </div>
                      <img src="<?= htmlspecialchars($foto['caminhofoto']); ?>" alt="<?= htmlspecialchars($foto['descricao'] ?: 'Foto do produto'); ?>" class="preview-foto-form">
                      <div>
                        <label for="descExistente_<?= (int) $foto['codfoto']; ?>" class="form-label small fw-semibold mb-1">Descrição</label>
                        <input
                          type="text"
                          id="descExistente_<?= (int) $foto['codfoto']; ?>"
                          name="descricoesExistentes[<?= (int) $foto['codfoto']; ?>]"
                          class="form-control form-control-sm"
                          maxlength="255"
                          value="<?= htmlspecialchars($foto['descricao'] ?? ''); ?>"
                        >
                      </div>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
            <p id="textoSemFotosExistentes" class="text-muted small <?= empty($fotos) ? '' : 'd-none'; ?>">
              Este produto ainda não possui fotos salvas.
            </p>
          </div>

          <!-- Adicionar novas fotos -->
          <div class="mt-4 p-3 p-md-4 area-fotos-form">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <div>
                <h2 class="h6 fw-bold titulo-pagina mb-0">
                  <i class="bi bi-images me-1" aria-hidden="true"></i>Adicionar Novas Fotos
                </h2>
                <small class="text-muted">Upload salvo em <code>fotos/</code> (JPG, PNG ou WebP até 5 MB) ou link/caminho.</small>
              </div>
              <button type="button" id="btnAdicionarFoto" class="btn btn-outline-success btn-sm fw-semibold">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Adicionar Foto
              </button>
            </div>

            <div id="listaNovasFotos" class="row g-3"></div>
            <p id="textoSemNovasFotos" class="text-muted small mb-0">
              Nenhuma nova foto selecionada nesta edição.
            </p>
          </div>

          <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" id="btnSalvar" class="btn btn-feira px-4">
              <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Salvar Alterações
            </button>
            <a href="listaproduto.php" class="btn btn-outline-secondary">Voltar</a>
          </div>
        </form>
      </div>
    </div>
  <?php } ?>
</section>

<?php if ($produto) { ?>
<script>
function excluirFotoExistente(codfoto) {
  Swal.fire({
    title: 'Excluir esta foto?',
    text: 'A fotografia será removida sem descartar suas alterações no formulário.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc3545',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Sim, excluir',
    cancelButtonText: 'Cancelar'
  }).then(function (result) {
    if (!result.isConfirmed) return;

    var fd = new FormData();
    fd.append('codfoto', String(codfoto));

    fetch('removefoto_ajax.php', { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data.sucesso) {
          var card = document.querySelector('[data-foto-item="' + codfoto + '"]');
          if (card) card.remove();
          var container = document.getElementById('listaFotosExistentes');
          document.getElementById('textoSemFotosExistentes').classList.toggle('d-none', container.children.length > 0);
          mostrarAlerta('alertaPagina', data.mensagem, 'sucesso');
        } else {
          mostrarAlerta('alertaPagina', data.mensagem || 'Erro ao excluir a foto.', 'erro');
        }
      })
      .catch(function () {
        mostrarAlerta('alertaPagina', 'Erro de conexão ao excluir a foto.', 'erro');
      });
  });
}

document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('formEditaProduto');
  var inputNome = document.getElementById('nomeproduto');
  var selectTipo = document.getElementById('codtipofk');
  var inputQtd = document.getElementById('quantidade');
  var inputValor = document.getElementById('valor');
  var inputData = document.getElementById('datavencimento');
  var avisoVencido = document.getElementById('avisoVencido');

  inputValor.addEventListener('input', function () {
    inputValor.value = aplicarMascaraMoeda(inputValor.value);
    inputValor.classList.remove('is-invalid');
  });

  inputData.addEventListener('input', function () {
    inputData.value = aplicarMascaraData(inputData.value);
    inputData.classList.remove('is-invalid');
    var iso = dataBrParaIso(inputData.value);
    if (iso) {
      avisoVencido.classList.toggle('d-none', calcularStatusValidade(iso).codigo !== 'vencido');
    }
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
    }, true);

    aplicarFeedbackCampo(inputNome, validacao.erros.nomeproduto, document.getElementById('erroNomeproduto'));
    aplicarFeedbackCampo(selectTipo, validacao.erros.codtipofk, document.getElementById('erroCodtipofk'));
    aplicarFeedbackCampo(inputQtd, validacao.erros.quantidade, document.getElementById('erroQuantidade'));
    aplicarFeedbackCampo(inputValor, validacao.erros.valor, document.getElementById('erroValor'));
    aplicarFeedbackCampo(inputData, validacao.erros.datavencimento, document.getElementById('erroDatavencimento'));
    avisoVencido.classList.toggle('d-none', !validacao.avisoVencido);

    var fotosOk = validarNovasFotosNoFormulario('listaNovasFotos');

    if (!validacao.valido || !fotosOk) {
      mostrarAlerta('alertaPagina', 'Corrija os campos destacados em vermelho antes de salvar.', 'erro');
      return;
    }

    Swal.fire({
      title: 'Deseja salvar as alterações?',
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

<?php
$scriptsExtras = ['js/fotos.js'];
include __DIR__ . '/rodape.php';
?>
