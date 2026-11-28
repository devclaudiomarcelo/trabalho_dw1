<?php
$ehPrincipal = ($paginaAtiva === 'principal');
$ehCadastros = in_array($paginaAtiva, ['cad-produto', 'cad-tipo'], true);
$ehListagens = in_array($paginaAtiva, ['lista-produto', 'lista-tipo', 'produtos-tipo'], true);
?>
<header class="sticky-top">
  <nav class="navbar navbar-expand-lg navbar-dark navbar-feira" aria-label="Navegação principal">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">
        <span class="icone-marca">
          <i class="bi bi-basket2-fill text-warning" aria-hidden="true"></i>
        </span>
        <span>Feira Livre</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNavegacao" aria-controls="menuNavegacao" aria-expanded="false" aria-label="Abrir menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menuNavegacao">
        <ul class="navbar-nav ms-auto gap-1 gap-lg-2 mt-2 mt-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= $ehPrincipal ? 'active' : ''; ?>" <?= $ehPrincipal ? 'aria-current="page"' : ''; ?> href="index.php">
              <i class="bi bi-house-door me-1" aria-hidden="true"></i>Principal
            </a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= $ehCadastros ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Cadastros
            </a>
            <ul class="dropdown-menu dropdown-menu-end menu-feira shadow">
              <li>
                <a class="dropdown-item <?= $paginaAtiva === 'cad-produto' ? 'active' : ''; ?>" href="produto.php">
                  <i class="bi bi-box-seam me-2" aria-hidden="true"></i>Novo Produto
                </a>
              </li>
              <li>
                <a class="dropdown-item <?= $paginaAtiva === 'cad-tipo' ? 'active' : ''; ?>" href="tipoproduto.php">
                  <i class="bi bi-tag me-2" aria-hidden="true"></i>Novo Tipo de Produto
                </a>
              </li>
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= $ehListagens ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-list-ul me-1" aria-hidden="true"></i>Listar
            </a>
            <ul class="dropdown-menu dropdown-menu-end menu-feira shadow">
              <li>
                <a class="dropdown-item <?= $paginaAtiva === 'lista-produto' ? 'active' : ''; ?>" href="listaproduto.php">
                  <i class="bi bi-table me-2" aria-hidden="true"></i>Produtos
                </a>
              </li>
              <li>
                <a class="dropdown-item <?= in_array($paginaAtiva, ['lista-tipo', 'produtos-tipo'], true) ? 'active' : ''; ?>" href="listatipoproduto.php">
                  <i class="bi bi-tags me-2" aria-hidden="true"></i>Tipos de Produto
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
