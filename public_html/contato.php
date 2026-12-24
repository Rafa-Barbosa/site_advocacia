<?php
$base = '';
$pageTitle = 'Contato — Fale com a Postal Advocacia em Canoas/RS';
$pageDescription = 'Entre em contato com a Postal Advocacia: telefone, WhatsApp, e-mail, formulário e localização em Canoas/RS. Atendimento em Direito de Trânsito, Cível, Previdenciário e da Saúde.';
$canonicalPath = '/contato.php';
$activeMenu = 'contato';
require '../includes/header.php';
?>

<main id="conteudo-principal">

  <section class="page-header">
    <div class="container">
      <nav class="breadcrumb-pa small mb-2">
        <a href="index.php">Início</a> <span class="mx-1">/</span> <span class="active">Contato</span>
      </nav>
      <h1>Fale com a Postal Advocacia</h1>
      <p class="mb-0" style="max-width:680px; color:#dce4f7;">Estamos prontos para ouvir o seu caso. Escolha o canal mais conveniente para você.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row g-5">

        <div class="col-lg-5">
          <div class="reveal">
            <span class="section-title-tag">Informações</span>
            <h2 class="h3 mb-4">Canais de atendimento</h2>

            <div class="info-contato-item">
              <div class="info-contato-icon"><i class="bi bi-geo-alt-fill"></i></div>
              <div>
                <h3 class="h6 mb-1">Endereço</h3>
                <p class="text-secondary small mb-0"><?= ENDERECO_LOGRADOURO ?><br><?= ENDERECO_BAIRRO ?> — <?= ENDERECO_CIDADE ?><br>CEP <?= ENDERECO_CEP ?></p>
              </div>
            </div>

            <div class="info-contato-item">
              <div class="info-contato-icon"><i class="bi bi-telephone-fill"></i></div>
              <div>
                <h3 class="h6 mb-1">Telefone</h3>
                <p class="text-secondary small mb-0"><a href="tel:<?= PHONE_TEL ?>"><?= PHONE_DISPLAY ?></a></p>
              </div>
            </div>

            <div class="info-contato-item">
              <div class="info-contato-icon"><i class="bi bi-whatsapp"></i></div>
              <div>
                <h3 class="h6 mb-1">WhatsApp</h3>
                <p class="text-secondary small mb-0"><a href="<?= whatsapp_link() ?>" target="_blank" rel="noopener"><?= WHATSAPP_DISPLAY ?></a></p>
              </div>
            </div>

            <div class="info-contato-item">
              <div class="info-contato-icon"><i class="bi bi-envelope-fill"></i></div>
              <div>
                <h3 class="h6 mb-1">E-mail</h3>
                <p class="text-secondary small mb-0"><a href="mailto:<?= EMAIL_CONTATO ?>"><?= EMAIL_CONTATO ?></a></p>
              </div>
            </div>

            <div class="info-contato-item">
              <div class="info-contato-icon"><i class="bi bi-instagram"></i></div>
              <div>
                <h3 class="h6 mb-1">Instagram</h3>
                <p class="text-secondary small mb-0"><a href="<?= INSTAGRAM_URL ?>" target="_blank" rel="noopener">@postal_advocacia</a></p>
              </div>
            </div>

            <div class="info-contato-item">
              <div class="info-contato-icon"><i class="bi bi-clock-fill"></i></div>
              <div>
                <h3 class="h6 mb-1">Horário de atendimento</h3>
                <p class="text-secondary small mb-0">Segunda a sexta, das 9h às 18h</p>
              </div>
            </div>

            <div class="map-frame mt-4 reveal">
              <iframe src="<?= MAPS_EMBED_SRC ?>" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Localização da Postal Advocacia"></iframe>
            </div>
            <a href="<?= MAPS_LINK ?>" target="_blank" rel="noopener" class="small d-inline-block mt-2">
              <i class="bi bi-signpost-2-fill me-1"></i> Ver rota no Google Maps
            </a>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="form-contato reveal reveal-delay-1">
            <span class="section-title-tag">Formulário</span>
            <h2 class="h3 mb-4">Envie sua mensagem</h2>

            <div id="formFeedback" class="alert d-none" role="alert"></div>

            <form id="formContato" novalidate>
              <!-- Honeypot anti-spam -->
              <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">

              <div class="row g-3">
                <div class="col-md-6">
                  <label for="nome" class="form-label">Nome completo *</label>
                  <input type="text" class="form-control" id="nome" name="nome" required minlength="3">
                  <div class="invalid-feedback">Informe seu nome completo.</div>
                </div>
                <div class="col-md-6">
                  <label for="telefone" class="form-label">Telefone / WhatsApp</label>
                  <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="(51) 90000-0000">
                </div>
                <div class="col-md-6">
                  <label for="email" class="form-label">E-mail *</label>
                  <input type="email" class="form-control" id="email" name="email" required>
                  <div class="invalid-feedback">Informe um e-mail válido.</div>
                </div>
                <div class="col-md-6">
                  <label for="area" class="form-label">Área de interesse</label>
                  <select class="form-select" id="area" name="area">
                    <option value="" selected>Selecione uma opção</option>
                    <?php foreach ($areas_atuacao as $slug => $area): ?>
                    <option value="<?= htmlspecialchars($area['titulo']) ?>"><?= $area['titulo'] ?></option>
                    <?php endforeach; ?>
                    <option value="Outro assunto">Outro assunto</option>
                  </select>
                </div>
                <div class="col-12">
                  <label for="mensagem" class="form-label">Mensagem *</label>
                  <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required minlength="10" placeholder="Conte um pouco sobre o seu caso..."></textarea>
                  <div class="invalid-feedback">Descreva brevemente o seu caso.</div>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary-pa w-100">
                    <i class="bi bi-send-fill me-1"></i> Enviar mensagem
                  </button>
                </div>
                <div class="col-12 text-center">
                  <span class="text-secondary small">ou</span>
                </div>
                <div class="col-12">
                  <a href="<?= whatsapp_link() ?>" target="_blank" rel="noopener" class="btn btn-whatsapp w-100">
                    <i class="bi bi-whatsapp"></i> Falar direto pelo WhatsApp
                  </a>
                </div>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php require '../includes/footer.php'; ?>
