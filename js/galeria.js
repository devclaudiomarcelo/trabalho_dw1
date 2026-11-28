// ============================================================================
// Galeria / Bootstrap Carousel de múltiplas fotos + AJAX (listaproduto.php)
// ============================================================================

var produtoGaleriaAtualId = null;
var modalFotosBs = null;

function atualizarMiniaturaNaTabela(codproduto, fotos) {
  var celulaFoto = document.querySelector('[data-celula-foto="' + codproduto + '"]');
  var contadorEl = document.querySelector('[data-contador-fotos="' + codproduto + '"]');
  var btnExcluir = document.querySelector('[data-btn-excluir-prod="' + codproduto + '"]');
  var nomeProd = (window.NOMES_PRODUTOS && window.NOMES_PRODUTOS[codproduto]) || 'Produto';

  if (celulaFoto) {
    if (fotos.length > 0) {
      celulaFoto.innerHTML =
        '<img src="' +
        escaparHtml(fotos[0].caminhofoto) +
        '" alt="Foto de ' +
        escaparHtml(nomeProd) +
        '" class="thumb-produto" onclick="abrirGaleria(' + codproduto + ')">';
    } else {
      celulaFoto.innerHTML =
        '<div class="sem-foto-box" onclick="abrirGaleria(' + codproduto + ')" title="Abrir galeria para adicionar fotos">' +
          '<i class="bi bi-image" aria-hidden="true"></i>' +
          '<span>Sem foto</span>' +
        '</div>';
    }
  }

  if (contadorEl) {
    contadorEl.innerHTML =
      '<i class="bi bi-images me-1" aria-hidden="true"></i>' +
      fotos.length + (fotos.length === 1 ? ' foto' : ' fotos');
  }

  if (btnExcluir) {
    btnExcluir.setAttribute('data-qtd-fotos', String(fotos.length));
  }
}

function renderizarGaleriaModal(codproduto) {
  var fotos = (window.FOTOS_PRODUTOS && window.FOTOS_PRODUTOS[codproduto]) || [];
  var nomeProd = (window.NOMES_PRODUTOS && window.NOMES_PRODUTOS[codproduto]) || ('Produto #' + codproduto);
  var temFotos = fotos.length > 0;

  document.getElementById('modalFotosTitulo').textContent =
    'Galeria — ' + nomeProd + ' (' + fotos.length + ')';

  document.getElementById('containerCarrossel').classList.toggle('d-none', !temFotos);
  document.getElementById('blocoMiniaturas').classList.toggle('d-none', !temFotos);
  document.getElementById('mensagemSemFotos').classList.toggle('d-none', temFotos);

  if (!temFotos) {
    document.getElementById('carrosselIndicadores').innerHTML = '';
    document.getElementById('carrosselItens').innerHTML = '';
    document.getElementById('gradeMiniaturas').innerHTML = '';
    return;
  }

  document.getElementById('carrosselIndicadores').innerHTML = fotos
    .map(function (_foto, idx) {
      return (
        '<button type="button" data-bs-target="#carrosselFotos" data-bs-slide-to="' +
        idx +
        '" class="' + (idx === 0 ? 'active' : '') + '" aria-label="Foto ' + (idx + 1) + '"></button>'
      );
    })
    .join('');

  document.getElementById('carrosselItens').innerHTML = fotos
    .map(function (foto, idx) {
      var legenda = foto.descricao || ('Foto ' + (idx + 1) + ' de ' + nomeProd);
      return (
        '<div class="carousel-item ' + (idx === 0 ? 'active' : '') + '">' +
          '<img src="' + escaparHtml(foto.caminhofoto) + '" class="d-block carousel-img-feira" alt="' + escaparHtml(legenda) + '">' +
          '<div class="carousel-caption d-block">' +
            '<span class="legenda-carrossel small text-white">' + escaparHtml(legenda) + '</span>' +
          '</div>' +
        '</div>'
      );
    })
    .join('');

  document.getElementById('gradeMiniaturas').innerHTML = fotos
    .map(function (foto, idx) {
      return (
        '<div class="col-6 col-sm-4 col-md-3">' +
          '<div class="card card-miniatura h-100 ' + (idx === 0 ? 'ativa' : '') + '" data-miniatura-idx="' + idx + '">' +
            '<img src="' + escaparHtml(foto.caminhofoto) + '" class="miniatura-modal" alt="Miniatura ' + (idx + 1) + '" data-bs-target="#carrosselFotos" data-bs-slide-to="' + idx + '">' +
            '<div class="card-body p-2 d-flex flex-column justify-content-between gap-2">' +
              '<small class="text-muted text-truncate" title="' + escaparHtml(foto.descricao || '') + '">' +
                escaparHtml(foto.descricao || 'Sem descrição') +
              '</small>' +
              '<button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="excluirFotoGaleria(' + foto.codfoto + ')">' +
                '<i class="bi bi-trash me-1" aria-hidden="true"></i>Excluir foto' +
              '</button>' +
            '</div>' +
          '</div>' +
        '</div>'
      );
    })
    .join('');
}

function abrirGaleria(codproduto) {
  produtoGaleriaAtualId = codproduto;
  esconderAlerta('alertaModalFotos');
  var formModal = document.getElementById('formAdicionarFotoModal');
  if (formModal) {
    formModal.reset();
    document.getElementById('modalCampoArquivo').classList.remove('d-none');
    document.getElementById('modalCampoUrl').classList.add('d-none');
  }
  renderizarGaleriaModal(codproduto);
  modalFotosBs.show();
}

function excluirFotoGaleria(codfoto) {
  Swal.fire({
    title: 'Excluir esta foto?',
    text: 'A fotografia será removida da galeria do produto.',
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
          window.FOTOS_PRODUTOS[produtoGaleriaAtualId] = data.fotos;
          renderizarGaleriaModal(produtoGaleriaAtualId);
          atualizarMiniaturaNaTabela(produtoGaleriaAtualId, data.fotos);
          mostrarAlerta('alertaModalFotos', data.mensagem, 'sucesso');
        } else {
          mostrarAlerta('alertaModalFotos', data.mensagem || 'Erro ao excluir foto.', 'erro');
        }
      })
      .catch(function () {
        mostrarAlerta('alertaModalFotos', 'Erro de conexão ao excluir a foto.', 'erro');
      });
  });
}

document.addEventListener('DOMContentLoaded', function () {
  var modalEl = document.getElementById('modalFotos');
  if (!modalEl) return;

  // Garante que o modal fique direto no <body>, sempre acima do .modal-backdrop
  document.body.appendChild(modalEl);
  modalFotosBs = new bootstrap.Modal(modalEl);

  var carrosselEl = document.getElementById('carrosselFotos');
  if (carrosselEl) {
    carrosselEl.addEventListener('slid.bs.carousel', function (evento) {
      document.querySelectorAll('#gradeMiniaturas .card-miniatura').forEach(function (card) {
        var idx = parseInt(card.getAttribute('data-miniatura-idx'), 10);
        card.classList.toggle('ativa', idx === evento.to);
      });
    });
  }

  var selectOrigem = document.getElementById('modalOrigemFoto');
  if (selectOrigem) {
    selectOrigem.addEventListener('change', function () {
      var ehUrl = this.value === 'url';
      document.getElementById('modalCampoArquivo').classList.toggle('d-none', ehUrl);
      document.getElementById('modalCampoUrl').classList.toggle('d-none', !ehUrl);
    });
  }

  var formFoto = document.getElementById('formAdicionarFotoModal');
  if (formFoto) {
    formFoto.addEventListener('submit', function (evento) {
      evento.preventDefault();
      if (!produtoGaleriaAtualId) return;

      esconderAlerta('alertaModalFotos');
      var origem = document.getElementById('modalOrigemFoto').value;
      var descricao = document.getElementById('modalDescricaoFoto').value.trim();
      var fd = new FormData();
      fd.append('codprodutofk', String(produtoGaleriaAtualId));

      if (origem === 'arquivo') {
        var arquivo = document.getElementById('modalArquivoFoto').files[0];
        var erroArq = validarFotoArquivo(arquivo, descricao);
        if (erroArq) {
          mostrarAlerta('alertaModalFotos', erroArq, 'erro');
          return;
        }
        fd.append('imagens[]', arquivo);
        fd.append('imagensDescricoes[]', descricao);
      } else {
        var url = document.getElementById('modalUrlFoto').value.trim();
        var erroUrl = validarFotoUrl(url, descricao);
        if (erroUrl) {
          mostrarAlerta('alertaModalFotos', erroUrl, 'erro');
          return;
        }
        fd.append('urlsFotos', JSON.stringify([{ caminhofoto: url, descricao: descricao }]));
      }

      fetch('addfoto_ajax.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data.sucesso) {
            window.FOTOS_PRODUTOS[produtoGaleriaAtualId] = data.fotos;
            formFoto.reset();
            document.getElementById('modalCampoArquivo').classList.remove('d-none');
            document.getElementById('modalCampoUrl').classList.add('d-none');
            renderizarGaleriaModal(produtoGaleriaAtualId);
            atualizarMiniaturaNaTabela(produtoGaleriaAtualId, data.fotos);
            mostrarAlerta('alertaModalFotos', data.mensagem, 'sucesso');
          } else {
            mostrarAlerta('alertaModalFotos', data.mensagem || 'Erro ao adicionar foto.', 'erro');
          }
        })
        .catch(function () {
          mostrarAlerta('alertaModalFotos', 'Erro de conexão ao enviar a foto.', 'erro');
        });
    });
  }
});
