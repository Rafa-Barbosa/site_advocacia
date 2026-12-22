<footer class="site-footer">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <img src="<?= $base ?>assets/img/logo3.png" alt="Postal Advocacia" height="60" class="mb-3 footer-logo">
        <p class="text-light-70 mb-1"><?= SITE_SLOGAN ?></p>
        <p class="text-light-70 small mb-0"><?= FIRM_OAB ?></p>
        <p class="text-light-70 small"><?= LAWYER_NAME ?> — <?= LAWYER_OAB ?></p>
        <div class="d-flex gap-3 mt-3">
          <a href="<?= INSTAGRAM_URL ?>" target="_blank" rel="noopener" class="social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="<?= whatsapp_link() ?>" target="_blank" rel="noopener" class="social-icon" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          <a href="mailto:<?= EMAIL_CONTATO ?>" class="social-icon" aria-label="E-mail"><i class="bi bi-envelope-fill"></i></a>
        </div>
      </div>

      <div class="col-lg-2 col-6">
        <h3 class="footer-heading">Institucional</h3>
        <ul class="footer-links">
          <li><a href="<?= $base ?>index.php">Início</a></li>
          <li><a href="<?= $base ?>sobre.php">Sobre o Escritório</a></li>
          <li><a href="<?= $base ?>areas-de-atuacao.php">Áreas de Atuação</a></li>
          <li><a href="<?= $base ?>contato.php">Contato</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-6">
        <h3 class="footer-heading">Áreas de Atuação</h3>
        <ul class="footer-links">
          <?php foreach ($areas_atuacao as $slug => $area): ?>
          <li><a href="<?= $base . $area['url'] ?>"><?= $area['titulo'] ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="col-lg-3">
        <h3 class="footer-heading">Contato</h3>
        <ul class="footer-links">
          <li><i class="bi bi-geo-alt-fill me-2"></i><?= ENDERECO_LOGRADOURO ?>, <?= ENDERECO_BAIRRO ?>, <?= ENDERECO_CIDADE ?></li>
          <li><i class="bi bi-telephone-fill me-2"></i><a href="tel:<?= PHONE_TEL ?>"><?= PHONE_DISPLAY ?></a></li>
          <li><i class="bi bi-whatsapp me-2"></i><a href="<?= whatsapp_link() ?>" target="_blank" rel="noopener"><?= WHATSAPP_DISPLAY ?></a></li>
          <li><i class="bi bi-envelope-fill me-2"></i><a href="mailto:<?= EMAIL_CONTATO ?>"><?= EMAIL_CONTATO ?></a></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="footer-bottom py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
      <p class="mb-0 small">&copy; <?= date('Y') ?> <?= SITE_NAME ?> — Todos os direitos reservados.</p>
      <p class="mb-0 small">As informações deste site têm caráter meramente informativo e não constituem aconselhamento jurídico individual.</p>
    </div>
  </div>
</footer>

<!-- Botão flutuante do WhatsApp -->
<a href="<?= whatsapp_link() ?>" target="_blank" rel="noopener" class="whatsapp-float" aria-label="Conversar no WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>

<!-- Botão voltar ao topo -->
<button id="btnTopo" class="btn-topo" aria-label="Voltar ao topo">
  <i class="bi bi-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>assets/js/main.js"></script>
</body>
</html>
