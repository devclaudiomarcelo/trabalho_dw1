// ============================================================================
// Manipulação dinâmica do DOM para anexação de múltiplas fotos (Relação 1:N)
// Compatível com envio nativo de formulários PHP (multipart/form-data)
// ============================================================================

var contadorCamposFoto = 0;

function atualizarTextoSemFotos(containerId, textoVazioId) {
  var container = document.getElementById(containerId);
  var textoVazio = document.getElementById(textoVazioId);
  if (!container || !textoVazio) return;
  textoVazio.classList.toggle('d-none', container.children.length > 0);
}

function adicionarBlocoFoto(containerId, textoVazioId) {
  var container = document.getElementById(containerId);
  if (!container) return;

  contadorCamposFoto += 1;
  var uid = contadorCamposFoto;

  var coluna = document.createElement('div');
  coluna.className = 'col-md-6 col-lg-4 bloco-nova-foto';

  coluna.innerHTML =
    '<div class="card card-foto-item h-100">' +
      '<div class="card-body p-2 d-flex flex-column gap-2">' +
        '<div class="d-flex justify-content-between align-items-center">' +
          '<span class="badge bg-success-subtle text-success-emphasis">Foto #' + uid + '</span>' +
          '<button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 btn-remover-foto" title="Remover foto" aria-label="Remover foto ' + uid + '">' +
            '<i class="bi bi-x-lg" aria-hidden="true"></i>' +
          '</button>' +
        '</div>' +

        '<div class="preview-vazio box-preview-vazio">' +
          '<i class="bi bi-image fs-4 mb-1" aria-hidden="true"></i>' +
          '<span>Prévia da imagem</span>' +
        '</div>' +
        '<img src="" alt="Prévia da foto ' + uid + '" class="preview-foto-form img-preview d-none">' +

        '<div>' +
          '<label for="origem_' + uid + '" class="form-label small fw-semibold mb-1">Origem da foto</label>' +
          '<select id="origem_' + uid + '" class="form-select form-select-sm select-origem">' +
            '<option value="arquivo" selected>Upload (pasta fotos/)</option>' +
            '<option value="url">Link / Caminho</option>' +
          '</select>' +
        '</div>' +

        '<div class="grupo-arquivo">' +
          '<label for="arquivo_' + uid + '" class="form-label small fw-semibold mb-1">Imagem *</label>' +
          '<input type="file" id="arquivo_' + uid + '" name="imagens[]" class="form-control form-control-sm input-arquivo" accept="image/jpeg,image/png,image/webp">' +
          '<div class="invalid-feedback msg-erro-foto"></div>' +
        '</div>' +

        '<div class="grupo-url d-none">' +
          '<label for="url_' + uid + '" class="form-label small fw-semibold mb-1">URL ou fotos/arquivo *</label>' +
          '<input type="text" id="url_' + uid + '" name="urlsCaminho[]" class="form-control form-control-sm input-url" maxlength="255" placeholder="https://... ou fotos/maca.jpg" disabled>' +
          '<div class="invalid-feedback msg-erro-foto"></div>' +
        '</div>' +

        '<div>' +
          '<label for="desc_' + uid + '" class="form-label small fw-semibold mb-1">Descrição</label>' +
          '<input type="text" id="desc_' + uid + '" name="imagensDescricoes[]" class="form-control form-control-sm input-descricao" maxlength="255" placeholder="Ex.: Frutas frescas na banca">' +
        '</div>' +
      '</div>' +
    '</div>';

  var boxVazio = coluna.querySelector('.box-preview-vazio');
  var imgPreview = coluna.querySelector('.img-preview');
  var selectOrigem = coluna.querySelector('.select-origem');
  var grupoArquivo = coluna.querySelector('.grupo-arquivo');
  var grupoUrl = coluna.querySelector('.grupo-url');
  var inputArquivo = coluna.querySelector('.input-arquivo');
  var inputUrl = coluna.querySelector('.input-url');
  var inputDesc = coluna.querySelector('.input-descricao');
  var btnRemover = coluna.querySelector('.btn-remover-foto');

  var urlTemporaria = null;

  function mostrarPrevia(src) {
    if (src) {
      imgPreview.src = src;
      imgPreview.classList.remove('d-none');
      boxVazio.classList.add('d-none');
    } else {
      imgPreview.src = '';
      imgPreview.classList.add('d-none');
      boxVazio.classList.remove('d-none');
    }
  }

  selectOrigem.addEventListener('change', function () {
    var ehUrl = selectOrigem.value === 'url';
    grupoArquivo.classList.toggle('d-none', ehUrl);
    grupoUrl.classList.toggle('d-none', !ehUrl);
    inputArquivo.disabled = ehUrl;
    inputUrl.disabled = !ehUrl;
    inputDesc.name = ehUrl ? 'urlsDescricao[]' : 'imagensDescricoes[]';
    inputArquivo.classList.remove('is-invalid');
    inputUrl.classList.remove('is-invalid');

    if (ehUrl) {
      mostrarPrevia(inputUrl.value.trim());
    } else if (inputArquivo.files && inputArquivo.files[0]) {
      if (urlTemporaria) URL.revokeObjectURL(urlTemporaria);
      urlTemporaria = URL.createObjectURL(inputArquivo.files[0]);
      mostrarPrevia(urlTemporaria);
    } else {
      mostrarPrevia('');
    }
  });

  inputArquivo.addEventListener('change', function () {
    inputArquivo.classList.remove('is-invalid');
    if (urlTemporaria) {
      URL.revokeObjectURL(urlTemporaria);
      urlTemporaria = null;
    }

    var arquivo = inputArquivo.files && inputArquivo.files[0];
    if (!arquivo) {
      mostrarPrevia('');
      return;
    }

    var erro = validarFotoArquivo(arquivo, '');
    if (erro) {
      inputArquivo.classList.add('is-invalid');
      grupoArquivo.querySelector('.msg-erro-foto').textContent = erro;
      mostrarPrevia('');
      return;
    }

    urlTemporaria = URL.createObjectURL(arquivo);
    mostrarPrevia(urlTemporaria);
  });

  inputUrl.addEventListener('input', function () {
    inputUrl.classList.remove('is-invalid');
    mostrarPrevia(inputUrl.value.trim());
  });

  imgPreview.addEventListener('error', function () {
    mostrarPrevia('');
  });

  btnRemover.addEventListener('click', function () {
    if (urlTemporaria) URL.revokeObjectURL(urlTemporaria);
    coluna.classList.add('saindo');
    setTimeout(function () {
      coluna.remove();
      atualizarTextoSemFotos(containerId, textoVazioId);
    }, 180);
  });

  container.appendChild(coluna);
  atualizarTextoSemFotos(containerId, textoVazioId);
}

// Valida todos os campos dinâmicos de fotos antes de submeter o formulário PHP
function validarNovasFotosNoFormulario(containerId) {
  var container = document.getElementById(containerId);
  if (!container) return true;

  var blocos = container.querySelectorAll('.bloco-nova-foto');
  var tudoValido = true;

  blocos.forEach(function (bloco) {
    var origem = bloco.querySelector('.select-origem').value;
    var descricao = bloco.querySelector('.input-descricao').value.trim();

    if (origem === 'arquivo') {
      var inputArq = bloco.querySelector('.input-arquivo');
      var erroEl = bloco.querySelector('.grupo-arquivo .msg-erro-foto');
      var arquivo = inputArq.files && inputArq.files[0];
      var erro = validarFotoArquivo(arquivo, descricao);

      if (erro) {
        inputArq.classList.add('is-invalid');
        erroEl.textContent = erro;
        tudoValido = false;
      } else {
        inputArq.classList.remove('is-invalid');
      }
    } else {
      var inputUrl = bloco.querySelector('.input-url');
      var erroUrlEl = bloco.querySelector('.grupo-url .msg-erro-foto');
      var url = inputUrl.value.trim();
      var erroUrl = validarFotoUrl(url, descricao);

      if (erroUrl) {
        inputUrl.classList.add('is-invalid');
        erroUrlEl.textContent = erroUrl;
        tudoValido = false;
      } else {
        inputUrl.classList.remove('is-invalid');
      }
    }
  });

  return tudoValido;
}

// Modal SweetAlert2 + AJAX para cadastrar novo tipo de produto sem recarregar o formulário
function abrirModalNovoTipo(selectId) {
  Swal.fire({
    title: 'Cadastrar Novo Tipo de Produto',
    input: 'text',
    inputLabel: 'Nome da Categoria',
    inputPlaceholder: 'Ex.: Frutas, Verduras, Laticínios...',
    showCancelButton: true,
    confirmButtonColor: '#15803d',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'Cadastrar',
    cancelButtonText: 'Cancelar',
    inputValidator: function (value) {
      if (!value || value.trim().length < 2) {
        return 'Informe o nome da categoria (mínimo 2 caracteres)!';
      }
      if (value.trim().length > 100) {
        return 'O nome pode ter no máximo 100 caracteres.';
      }
    }
  }).then(function (result) {
    if (!result.isConfirmed) return;

    var fd = new FormData();
    fd.append('nometipo', result.value.trim());

    fetch('salvatipo_ajax.php', { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data.sucesso) {
          var select = document.getElementById(selectId);
          var novaOpcao = new Option(data.nometipo, String(data.codtipo), true, true);
          select.add(novaOpcao);
          select.classList.remove('is-invalid');

          Swal.fire({
            icon: 'success',
            title: 'Tipo adicionado!',
            text: 'A categoria "' + data.nometipo + '" foi cadastrada e já está selecionada.',
            timer: 2000,
            showConfirmButton: false
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Atenção!',
            text: data.mensagem || 'Não foi possível cadastrar o tipo de produto.'
          });
        }
      })
      .catch(function () {
        Swal.fire({
          icon: 'error',
          title: 'Erro de conexão',
          text: 'Não foi possível se comunicar com o servidor.'
        });
      });
  });
}
