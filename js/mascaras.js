// ============================================================================
// Máscaras e funções de formatação (Moeda BRL, Data DD/MM/AAAA e Quantidade)
// ============================================================================

function formatarMoedaBRL(valor) {
  var numero = Number(valor);
  if (!isFinite(numero)) {
    return 'R$ 0,00';
  }
  return numero.toLocaleString('pt-BR', {
    style: 'currency',
    currency: 'BRL'
  });
}

function formatarValorParaInput(valor) {
  var numero = Number(valor);
  if (!isFinite(numero) || numero <= 0) {
    return '';
  }
  return numero.toLocaleString('pt-BR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}

// Formata dígitos digitados no formato 1.234,56
function aplicarMascaraMoeda(texto) {
  var digitos = String(texto || '').replace(/\D/g, '');
  if (!digitos) {
    return '';
  }
  var numero = parseInt(digitos, 10) / 100;
  return numero.toLocaleString('pt-BR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}

function converterMoedaParaNumero(texto) {
  var limpo = String(texto || '')
    .replace(/R\$/gi, '')
    .replace(/\s+/g, '')
    .trim();

  if (!limpo) {
    return NaN;
  }

  var normalizado = limpo.indexOf(',') !== -1
    ? limpo.replace(/\./g, '').replace(',', '.')
    : limpo;

  if (!/^\d+(\.\d{1,2})?$/.test(normalizado)) {
    return NaN;
  }
  return parseFloat(normalizado);
}

// Formata dígitos digitados no padrão DD/MM/AAAA
function aplicarMascaraData(texto) {
  var digitos = String(texto || '').replace(/\D/g, '').slice(0, 8);
  if (digitos.length <= 2) {
    return digitos;
  }
  if (digitos.length <= 4) {
    return digitos.slice(0, 2) + '/' + digitos.slice(2);
  }
  return digitos.slice(0, 2) + '/' + digitos.slice(2, 4) + '/' + digitos.slice(4);
}

// Valida se DD/MM/AAAA é uma data real do calendário e converte para YYYY-MM-DD
function dataBrParaIso(dataBr) {
  var match = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(String(dataBr || '').trim());
  if (!match) {
    return null;
  }

  var dia = parseInt(match[1], 10);
  var mes = parseInt(match[2], 10);
  var ano = parseInt(match[3], 10);

  if (ano < 1900 || ano > 2100 || mes < 1 || mes > 12 || dia < 1 || dia > 31) {
    return null;
  }

  var dataTeste = new Date(ano, mes - 1, dia);
  var valida =
    dataTeste.getFullYear() === ano &&
    dataTeste.getMonth() === mes - 1 &&
    dataTeste.getDate() === dia;

  if (!valida) {
    return null;
  }

  return (
    ano +
    '-' +
    String(mes).padStart(2, '0') +
    '-' +
    String(dia).padStart(2, '0')
  );
}

function dataIsoParaBr(dataIso) {
  var match = /^(\d{4})-(\d{2})-(\d{2})/.exec(String(dataIso || '').trim());
  if (!match) {
    return '';
  }
  return match[3] + '/' + match[2] + '/' + match[1];
}

function converterQuantidade(texto) {
  var limpo = String(texto || '').replace(/\s+/g, '').trim();
  if (!limpo) {
    return NaN;
  }

  var normalizado = limpo;
  if (limpo.indexOf(',') !== -1) {
    // Formato brasileiro com vírgula decimal (ex.: 1.000,50 ou 25,5)
    normalizado = limpo.replace(/\./g, '').replace(',', '.');
  } else if (/^\d{1,3}(\.\d{3})+$/.test(limpo)) {
    // Formato brasileiro com separador de milhar sem decimais (ex.: 1.000)
    normalizado = limpo.replace(/\./g, '');
  }

  if (!/^\d+(\.\d{1,2})?$/.test(normalizado)) {
    return NaN;
  }
  return parseFloat(normalizado);
}

function formatarQuantidade(valor) {
  var numero = Number(valor);
  if (!isFinite(numero)) {
    return '0';
  }
  return numero.toLocaleString('pt-BR', {
    minimumFractionDigits: Number.isInteger(numero) ? 0 : 2,
    maximumFractionDigits: 2
  });
}

function formatarQuantidadeParaInput(valor) {
  var numero = Number(valor);
  if (!isFinite(numero)) {
    return '0';
  }
  return numero.toLocaleString('pt-BR', {
    useGrouping: false,
    minimumFractionDigits: Number.isInteger(numero) ? 0 : 2,
    maximumFractionDigits: 2
  });
}
