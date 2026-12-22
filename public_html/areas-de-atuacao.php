<?php
$base = '';
$pageTitle = 'Áreas de Atuação — Trânsito, Cível, Previdenciário e Saúde';
$pageDescription = 'Conheça as áreas de atuação da Postal Advocacia em Canoas/RS: Direito de Trânsito, Direito Cível, Direito Previdenciário e Direito da Saúde.';
$canonicalPath = '/areas-de-atuacao.php';
$activeMenu = 'areas';
require '../includes/header.php';
?>

<main id="conteudo-principal">

  <section class="page-header">
    <div class="container">
      <nav class="breadcrumb-pa small mb-2">
        <a href="index.php">Início</a> <span class="mx-1">/</span> <span class="active">Áreas de Atuação</span>
      </nav>
      <h1>Áreas de Atuação</h1>
      <p class="mb-0" style="max-width:680px; color:#dce4f7;">Atuação especializada nos temas que mais impactam a vida das pessoas: trânsito, relações civis, aposentadoria e saúde.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row g-4">
        <?php foreach ($areas_atuacao as $slug => $area): ?>
        <div class="col-md-6">
          <div class="area-card reveal position-relative">
            <div class="area-icon"><i class="bi <?= $area['icone'] ?>"></i></div>
            <h2 class="h4"><?= $area['titulo'] ?></h2>
            <p class="text-secondary mb-3"><?= $area['resumo'] ?></p>
            <a href="<?= $area['url'] ?>" class="fw-semibold">Saiba mais <i class="bi bi-arrow-right"></i></a>
            <a href="<?= $area['url'] ?>" class="stretched-link" aria-label="Saiba mais sobre <?= $area['titulo'] ?>"></a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="cta-block reveal">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <h2 class="h2">Não sabe qual área se aplica ao seu caso?</h2>
            <p class="mb-0">Sem problema. Conte sua situação pelo WhatsApp e nós indicamos o melhor caminho jurídico.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="<?= whatsapp_link() ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg px-4 py-3">
              <i class="bi bi-whatsapp"></i> Falar no WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require '../includes/footer.php'; ?>
