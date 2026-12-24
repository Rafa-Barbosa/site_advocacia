<?php
/**
 * Página inicial da Postal Advocacia + porta de entrada do WordPress.
 *
 * O .htaccess envia para este arquivo toda URL que não existe em disco. É assim que
 * as páginas do WordPress (ex.: /dba-1a/) são servidas. Por isso, só a raiz do site
 * mostra a página inicial; o restante segue para o WordPress.
 *
 * ATENÇÃO: atualizações do WordPress podem sobrescrever este arquivo com o index.php
 * padrão. Se a página inicial sumir, basta restaurá-lo.
 */
$caminho = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$raiz = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
$ehPaginaInicial = in_array($caminho, ['', $raiz, $raiz . 'index.php'], true);

// Parâmetros que o WordPress atende na raiz (prévias, API REST, feeds, editor Elementor...).
// Parâmetros de campanha (utm_*, gclid, fbclid) continuam abrindo a página inicial.
$parametrosWp = ['p', 'page_id', 'attachment_id', 'post_type', 'preview', 'preview_id', 'rest_route', 'feed',
    's', 'author', 'cat', 'tag', 'm', 'sitemap', 'elementor-preview', 'elementor_library', 'customize_changeset_uuid'];

if (!$ehPaginaInicial || array_intersect_key($_GET, array_flip($parametrosWp))) {
    define('WP_USE_THEMES', true);
    require __DIR__ . '/wp-blog-header.php';
    return;
}

$base = '';
$pageTitle = 'Advogado em Canoas/RS — Trânsito, Cível, Previdenciário e Saúde';
$pageDescription = 'Postal Advocacia em Canoas/RS: Direito de Trânsito, Cível, Previdenciário e da Saúde. Atendimento presencial e online, próximo, ético e transparente.';
$canonicalPath = '/';
$activeMenu = 'home';
require __DIR__ . '/../includes/header.php';
?>

<main id="conteudo-principal">

  <section class="hero">
    <div class="container">
      <div class="row align-items-center gy-5 gx-lg-5">
        <div class="col-lg-7">
          <span class="hero-badge"><i class="bi bi-geo-alt-fill"></i> Escritório em <?= ENDERECO_CIDADE ?></span>
          <h1>Seus direitos defendidos com ética, técnica e proximidade</h1>
          <p class="lead mt-3 mb-4">A Postal Advocacia atua em Direito de Trânsito, Cível, Previdenciário e da Saúde, com análise individual de cada caso e comunicação clara do início ao fim.</p>
          <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
            <a href="<?= whatsapp_link() ?>" target="_blank" rel="noopener" class="btn btn-whatsapp px-4 py-3">
              <i class="bi bi-whatsapp"></i> Falar com um advogado
            </a>
            <a href="areas-de-atuacao.php" class="btn btn-outline-pa d-inline-flex align-items-center">Ver áreas de atuação</a>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="bg-white text-dark rounded-xl shadow-lg p-4 p-xl-5 text-start">
            <h2 class="h4 mb-4">Atendimento presencial e online</h2>
            <div class="info-contato-item">
              <div class="info-contato-icon"><i class="bi bi-telephone-fill"></i></div>
              <div>
                <h3 class="h6 mb-1">Telefone e WhatsApp</h3>
                <p class="small mb-0"><a href="tel:<?= PHONE_TEL ?>"><?= PHONE_DISPLAY ?></a></p>
              </div>
            </div>
            <div class="info-contato-item">
              <div class="info-contato-icon"><i class="bi bi-geo-alt-fill"></i></div>
              <div>
                <h3 class="h6 mb-1">Endereço</h3>
                <p class="text-secondary small mb-0"><?= ENDERECO_LOGRADOURO ?><br><?= ENDERECO_BAIRRO ?><br><?= ENDERECO_CIDADE ?></p>
              </div>
            </div>
            <div class="info-contato-item mb-0">
              <div class="info-contato-icon"><i class="bi bi-clock-fill"></i></div>
              <div>
                <h3 class="h6 mb-1">Horário de atendimento</h3>
                <p class="text-secondary small mb-0">Segunda a sexta, das 9h às 18h</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="text-center mx-auto reveal" style="max-width:720px;">
        <span class="section-title-tag">Áreas de atuação</span>
        <h2 class="section-title">Como podemos ajudar você</h2>
        <p class="section-subtitle mx-auto">Quatro áreas que impactam diretamente o dia a dia das pessoas. Escolha a sua para ver os serviços e as dúvidas mais comuns.</p>
      </div>
      <div class="row g-4 mt-3">
        <?php foreach ($areas_atuacao as $slug => $area): ?>
        <div class="col-md-6 col-xl-3 reveal">
          <div class="area-card position-relative">
            <div class="area-icon"><i class="bi <?= $area['icone'] ?>"></i></div>
            <h3><?= $area['titulo'] ?></h3>
            <p class="text-secondary mb-3"><?= $area['resumo'] ?></p>
            <a href="<?= $area['url'] ?>" class="fw-semibold stretched-link" aria-label="Saiba mais sobre <?= $area['titulo'] ?>">Saiba mais <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="row align-items-center gy-5 gx-lg-5">
        <div class="col-lg-6 reveal">
          <span class="section-title-tag">O escritório</span>
          <h2 class="section-title">Advocacia séria, próxima e resolutiva</h2>
          <p class="text-secondary">Acreditamos que cada processo carrega uma história e que o cliente merece ser ouvido com atenção antes de qualquer decisão jurídica.</p>
          <p class="text-secondary mb-4">A responsabilidade técnica é de <strong><?= LAWYER_NAME ?></strong> (<?= LAWYER_OAB ?>), que conduz cada caso com estratégia definida e transparência.</p>
          <a href="sobre.php" class="btn btn-primary-pa">Conheça o escritório</a>
        </div>
        <div class="col-lg-6 reveal reveal-delay-1">
          <div class="d-flex flex-column gap-4">
            <div class="diferencial-item">
              <div class="diferencial-icon bg-white"><i class="bi bi-person-heart"></i></div>
              <div>
                <h3 class="h5 mb-1">Atendimento humanizado</h3>
                <p class="text-secondary mb-0">Escuta atenta antes de qualquer definição de estratégia.</p>
              </div>
            </div>
            <div class="diferencial-item">
              <div class="diferencial-icon bg-white"><i class="bi bi-eye-fill"></i></div>
              <div>
                <h3 class="h5 mb-1">Transparência</h3>
                <p class="text-secondary mb-0">Explicações claras sobre prazos, honorários e possibilidades reais do seu caso.</p>
              </div>
            </div>
            <div class="diferencial-item">
              <div class="diferencial-icon bg-white"><i class="bi bi-shield-lock-fill"></i></div>
              <div>
                <h3 class="h5 mb-1">Ética</h3>
                <p class="text-secondary mb-0">Atuação conforme o Código de Ética da OAB, sem promessas irreais de resultado.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row align-items-center gy-5 gx-lg-5">
        <div class="col-lg-6 reveal">
          <div class="transito-visual rounded-xl">
            <i class="bi bi-car-front-fill transito-visual-icon" aria-hidden="true"></i>
            <div class="transito-visual-badges">
              <span class="transito-badge"><i class="bi bi-file-earmark-text-fill"></i> Defesa prévia</span>
              <span class="transito-badge"><i class="bi bi-people-fill"></i> Recurso à JARI</span>
              <span class="transito-badge"><i class="bi bi-bank2"></i> Recurso ao CETRAN</span>
            </div>
          </div>
        </div>
        <div class="col-lg-6 reveal reveal-delay-1">
          <span class="section-title-tag">Direito de Trânsito</span>
          <h2 class="section-title">Recebeu uma notificação sobre a sua CNH?</h2>
          <p class="text-secondary">Os recursos de trânsito têm prazos curtos. Quanto antes a notificação for analisada, mais opções de defesa podem estar disponíveis.</p>
          <ul class="problema-lista list-unstyled mb-4">
            <li><i class="bi bi-check-circle-fill"></i> <div>Suspensão e cassação da CNH</div></li>
            <li><i class="bi bi-check-circle-fill"></i> <div>Recurso de multas e excesso de pontos</div></li>
            <li><i class="bi bi-check-circle-fill"></i> <div>Autuações por embriaguez ao volante</div></li>
            <li><i class="bi bi-check-circle-fill"></i> <div>Indenização por acidentes de trânsito</div></li>
          </ul>
          <a href="areas/direito-de-transito.php" class="btn btn-primary-pa">Entenda como funciona a defesa</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="row align-items-center gy-5 gx-lg-5">
        <div class="col-lg-5 reveal">
          <span class="section-title-tag">Contato</span>
          <h2 class="section-title mb-4">Fale com a Postal Advocacia</h2>

          <div class="info-contato-item">
            <div class="info-contato-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
              <h3 class="h6 mb-1">Endereço</h3>
              <p class="text-secondary small mb-1"><?= ENDERECO_LOGRADOURO ?><br><?= ENDERECO_BAIRRO ?> — <?= ENDERECO_CIDADE ?><br>CEP <?= ENDERECO_CEP ?></p>
              <a href="<?= MAPS_LINK ?>" target="_blank" rel="noopener" class="small">Ver rota no Google Maps</a>
            </div>
          </div>
          <div class="info-contato-item">
            <div class="info-contato-icon"><i class="bi bi-whatsapp"></i></div>
            <div>
              <h3 class="h6 mb-1">WhatsApp</h3>
              <p class="small mb-0"><a href="<?= whatsapp_link() ?>" target="_blank" rel="noopener"><?= WHATSAPP_DISPLAY ?></a></p>
            </div>
          </div>
          <div class="info-contato-item">
            <div class="info-contato-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <h3 class="h6 mb-1">E-mail</h3>
              <p class="small mb-0"><a href="mailto:<?= EMAIL_CONTATO ?>"><?= EMAIL_CONTATO ?></a></p>
            </div>
          </div>

          <a href="contato.php" class="btn btn-primary-pa">Enviar uma mensagem</a>
        </div>
        <div class="col-lg-7 reveal reveal-delay-1">
          <div class="map-frame">
            <iframe src="<?= MAPS_EMBED_SRC ?>" style="height:440px;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Localização da Postal Advocacia"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
