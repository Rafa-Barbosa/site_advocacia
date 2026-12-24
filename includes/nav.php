<header class="site-header sticky-top">
  <div class="topbar d-none d-lg-block">
    <div class="container d-flex justify-content-end align-items-center gap-4 py-1">
      <a href="tel:<?= PHONE_TEL ?>" class="topbar-link"><i class="bi bi-telephone-fill"></i> <?= PHONE_DISPLAY ?></a>
      <a href="mailto:<?= EMAIL_CONTATO ?>" class="topbar-link"><i class="bi bi-envelope-fill"></i> <?= EMAIL_CONTATO ?></a>
      <a href="<?= INSTAGRAM_URL ?>" target="_blank" rel="noopener" class="topbar-link"><i class="bi bi-instagram"></i> @postal_advocacia</a>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $base ?>index.php">
        <img src="<?= $base ?>assets/img/logo2.png" alt="Postal Advocacia" height="52">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuPrincipal">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'home' ? 'active' : '' ?>" href="<?= $base ?>index.php">Início</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'sobre' ? 'active' : '' ?>" href="<?= $base ?>sobre.php">Sobre o Escritório</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= $activeMenu === 'areas' ? 'active' : '' ?>" href="<?= $base ?>areas-de-atuacao.php" id="dropdownAreas" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Áreas de Atuação
            </a>
            <ul class="dropdown-menu" aria-labelledby="dropdownAreas">
              <?php foreach ($areas_atuacao as $slug => $area): ?>
              <li><a class="dropdown-item" href="<?= $base . $area['url'] ?>"><i class="bi <?= $area['icone'] ?> me-2"></i><?= $area['titulo'] ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'contato' ? 'active' : '' ?>" href="<?= $base ?>contato.php">Contato</a>
          </li>
          <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
            <a class="btn btn-whatsapp" href="<?= whatsapp_link() ?>" target="_blank" rel="noopener">
              <i class="bi bi-whatsapp"></i> Fale Conosco
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
