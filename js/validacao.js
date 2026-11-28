// ============================================================================
// Validações client-side, cálculo de validade e utilitários compartilhados
// ============================================================================

var EXTENSOES_IMAGEM_VALIDAS = ['.jpg', '.jpeg', '.png', '.webp'];
var TAMANHO_MAXIMO_IMAGEM = 5 * 1024 * 1024; // 5 MB

function escaparHtml(texto) {
  return String(texto == null ? '' : texto)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function mostrarAlerta(idElemento, mensagem, tipo) {
  var el = document.getElementById(idElemento);
  if (!el) return;

  el.className = 'alert alert-dismissible fade show';
  if (tipo === 'erro') {
    el.classList.add('alert-danger');
  } else if (tipo === 'aviso') {
    el.classList.add('alert-warning');
  } else {
    el.classList.add('alert-success');
  }

  el.innerHTML =
    escaparHtml(mensagem) +
    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
}

function esconderAlerta(idElemento) {
  var el = document.getElementById(idElemento);
  if (!el) return;
  el.className = 'alert d-none';
  el.innerHTML = '';
}

function obterHojeIso() {
  var hoje = new Date();
  var ano = hoje.getFullYear();
  var mes = String(hoje.getMonth() + 1).padStart(2, '0');
  var dia = String(hoje.getDate()).padStart(2, '0');
  return ano + '-' + mes + '-' + dia;
}

function calcularStatusValidade(dataIso) {
  if (!/^\d{4}-\d{2}-\d{2}$/.test(String(dataIso || ''))) {
    return {
      codigo: 'vencido',
      rotulo: 'Data inválida',
      detalhe: 'Verificar data',
      badgeClasse: 'bg-secondary',
      icone: 'bi-question-circle-fill'
    };
  }

  var p1 = dataIso.split('-').map(Number);
  var p2 = obterHojeIso().split('-').map(Number);
  var msPorDia = 24 * 60 * 60 * 1000;
  var diffDias = Math.round(
    (Date.UTC(p1[0], p1[1] - 1, p1[2]) - Date.UTC(p2[0], p2[1] - 1, p2[2])) / msPorDia
  );

  if (diffDias < 0) {
    var atraso = Math.abs(diffDias);
    return {
      codigo: 'vencido',
      rotulo: 'Vencido',
      detalhe: atraso === 1 ? 'Vencido há 1 dia' : 'Vencido há ' + atraso + ' dias',
      badgeClasse: 'bg-danger',
      icone: 'bi-x-octagon-fill'
    };
  }

  if (diffDias === 0) {
    return {
      codigo: 'hoje',
      rotulo: 'Vence hoje',
      detalhe: 'Vence hoje',
      badgeClasse: 'bg-warning text-dark',
      icone: 'bi-exclamation-triangle-fill'
    };
  }

  if (diffDias <= 7) {
    return {
      codigo: 'proximo',
      rotulo: 'Próx. vencimento',
      detalhe: diffDias === 1 ? 'Vence em 1 dia' : 'Vence em ' + diffDias + ' dias',
      badgeClasse: 'bg-warning text-dark',
      icone: 'bi-exclamation-triangle-fill'
    };
  }

  return {
    codigo: 'valido',
    rotulo: 'No prazo',
    detalhe: 'Vence em ' + diffDias + ' dias',
    badgeClasse: 'bg-success',
    icone: 'bi-check-circle-fill'
  };
}

function aplicarFeedbackCampo(input, mensagemErro, elementoErro) {
  if (mensagemErro) {
    input.classList.remove('is-valid');
    input.classList.add('is-invalid');
    if (elementoErro) {
      elementoErro.textContent = mensagemErro;
    }
  } else {
    input.classList.remove('is-invalid');
    input.classList.add('is-valid');
  }
}

function validarFormularioProduto(campos, ehEdicao) {
  var erros = {};

  var nome = String(campos.nomeproduto || '').trim();
  if (nome.length < 2 || nome.length > 150) {
    erros.nomeproduto = 'Informe o nome do produto (entre 2 e 150 caracteres).';
  }

  var codtipo = parseInt(campos.codtipofk, 10);
  if (!codtipo || codtipo <= 0) {
    erros.codtipofk = 'Selecione o tipo de produto.';
  }

  var quantidade = converterQuantidade(campos.quantidade);
  if (!isFinite(quantidade) || quantidade < 0) {
    erros.quantidade = 'Informe uma quantidade válida (maior ou igual a 0).';
  }

  var valor = converterMoedaParaNumero(campos.valor);
  if (!isFinite(valor) || valor <= 0) {
    erros.valor = 'Informe um valor monetário maior que R$ 0,00.';
  }

  var dataIso = dataBrParaIso(campos.datavencimento);
  var avisoVencido = false;
  if (!dataIso) {
    erros.datavencimento = 'Informe uma data real válida no formato DD/MM/AAAA.';
  } else if (dataIso < obterHojeIso()) {
    if (!ehEdicao) {
      erros.datavencimento = 'No cadastro, a data de vencimento não pode ser anterior a hoje.';
    } else {
      avisoVencido = true;
    }
  }

  var valido = Object.keys(erros).length === 0;
  return {
    valido: valido,
    erros: erros,
    avisoVencido: avisoVencido,
    dados: valido
      ? {
          nomeproduto: nome,
          codtipofk: codtipo,
          quantidade: quantidade,
          valor: valor,
          datavencimento: dataIso
        }
      : null
  };
}

function validarFotoArquivo(arquivo, descricao) {
  if (!arquivo) {
    return 'Selecione uma imagem para envio.';
  }
  var nomeMinusculo = String(arquivo.name || '').toLowerCase();
  var extensaoOk = EXTENSOES_IMAGEM_VALIDAS.some(function (ext) {
    return nomeMinusculo.endsWith(ext);
  });
  if (!extensaoOk) {
    return 'Formato inválido. Use apenas JPG, PNG ou WebP.';
  }
  if (arquivo.size > TAMANHO_MAXIMO_IMAGEM) {
    return 'A imagem ultrapassa o limite de 5 MB.';
  }
  if (String(descricao || '').trim().length > 255) {
    return 'A descrição pode ter no máximo 255 caracteres.';
  }
  return null;
}

function validarFotoUrl(url, descricao) {
  var limpa = String(url || '').trim();
  if (!limpa) {
    return 'Informe a URL da imagem ou o caminho na pasta fotos/.';
  }
  if (limpa.length > 255) {
    return 'O caminho/URL pode ter no máximo 255 caracteres.';
  }
  var ehHttp = /^https?:\/\/.+/i.test(limpa);
  var ehPastaFotos = /^fotos\/[a-zA-Z0-9._-]+$/.test(limpa);
  if (!ehHttp && !ehPastaFotos) {
    return 'Use http://, https:// ou um arquivo dentro de fotos/ (ex.: fotos/maca.jpg).';
  }
  if (String(descricao || '').trim().length > 255) {
    return 'A descrição pode ter no máximo 255 caracteres.';
  }
  return null;
}

async function fazerRequisicaoJson(url, opcoes) {
  var resposta = await fetch(url, opcoes || {});
  var dados = {};
  try {
    dados = await resposta.json();
  } catch (e) {
    dados = {};
  }
  if (!resposta.ok) {
    throw new Error(dados.erro || 'Erro ao comunicar com o servidor (HTTP ' + resposta.status + ').');
  }
  return dados;
}

async function carregarSelectTipos(selectElemento, textoPadrao) {
  var tipos = await fazerRequisicaoJson('php/tipos.php');
  selectElemento.innerHTML = '<option value="">' + escaparHtml(textoPadrao) + '</option>';

  tipos.forEach(function (tipo) {
    var opcao = document.createElement('option');
    opcao.value = String(tipo.codtipo);
    opcao.textContent = tipo.nometipo;
    selectElemento.appendChild(opcao);
  });

  return tipos;
}
