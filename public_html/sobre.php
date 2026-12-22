<?php
$base = '';
$pageTitle = 'Sobre o Escritório — Postal Advocacia';
$pageDescription = 'Conheça a Postal Advocacia, escritório em Canoas/RS dedicado a Direito de Trânsito, Cível, Previdenciário e da Saúde, com atendimento ético e personalizado.';
$canonicalPath = '/sobre.php';
$activeMenu = 'sobre';
require '../includes/header.php';
?>

<main id="conteudo-principal">

  <section class="page-header">
    <div class="container">
      <nav class="breadcrumb-pa small mb-2">
        <a href="index.php">Início</a> <span class="mx-1">/</span> <span class="active">Sobre o Escritório</span>
      </nav>
      <h1>Sobre a Postal Advocacia</h1>
      <p class="mb-0" style="max-width:680px; color:#dce4f7;">Compromisso com a ética, a técnica jurídica e a proximidade com quem mais importa: você.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 reveal">
          <span class="section-title-tag">Nossa história</span>
          <h2 class="section-title">Advocacia séria, próxima e resolutiva</h2>
          <p class="text-secondary">A Postal Advocacia (<?= FIRM_OAB ?>) nasceu do propósito de oferecer uma advocacia acessível e verdadeiramente próxima do cliente, em Canoas/RS. Acreditamos que cada processo carrega uma história e que o cliente merece ser ouvido com atenção antes de qualquer decisão jurídica.</p>
          <p class="text-secondary">Ao longo da atuação, o escritório concentrou sua experiência em quatro frentes que impactam diretamente o dia a dia das pessoas: o direito de ir e vir no trânsito, as relações civis do cotidiano, a segurança da aposentadoria e o acesso à saúde.</p>
          <p class="text-secondary mb-0">Sob a responsabilidade técnica de <strong><?= LAWYER_NAME ?></strong> (<?= LAWYER_OAB ?>), cada caso é analisado individualmente, com estratégia jurídica clara e comunicação transparente do início ao fim.</p>
        </div>
        <div class="col-lg-6 reveal reveal-delay-1">
          <div class="row g-4">
            <div class="col-6">
              <div class="valor-card text-center">
                <i class="bi bi-award-fill d-block mb-2"></i>
                <h3 class="h6 mb-0">Registro regular</h3>
                <p class="small text-secondary mb-0"><?= FIRM_OAB ?></p>
              </div>
            </div>
            <div class="col-6">
              <div class="valor-card text-center">
                <i class="bi bi-geo-alt-fill d-block mb-2"></i>
                <h3 class="h6 mb-0">Sede própria</h3>
                <p class="small text-secondary mb-0">Canoas/RS</p>
              </div>
            </div>
            <div class="col-6">
              <div class="valor-card text-center">
                <i class="bi bi-diagram-3-fill d-block mb-2"></i>
                <h3 class="h6 mb-0">4 áreas</h3>
                <p class="small text-secondary mb-0">De atuação especializada</p>
              </div>
            </div>
            <div class="col-6">
              <div class="valor-card text-center">
                <i class="bi bi-chat-dots-fill d-block mb-2"></i>
                <h3 class="h6 mb-0">Atendimento</h3>
                <p class="small text-secondary mb-0">Presencial e online</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="text-center mx-auto reveal" style="max-width:720px;">
        <span class="section-title-tag">Nossos valores</span>
        <h2 class="section-title">O que orienta cada atendimento</h2>
      </div>
      <div class="row g-4 mt-3">
        <div class="col-md-6 col-lg-3">
          <div class="valor-card reveal">
            <i class="bi bi-shield-lock-fill"></i>
            <h3 class="h6 mt-3">Ética</h3>
            <p class="small text-secondary mb-0">Atuação em conformidade com o Código de Ética da OAB, sem promessas irreais de resultado.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="valor-card reveal reveal-delay-1">
            <i class="bi bi-eye-fill"></i>
            <h3 class="h6 mt-3">Transparência</h3>
            <p class="small text-secondary mb-0">Explicações claras sobre prazos, honorários e possibilidades reais do seu caso.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="valor-card reveal reveal-delay-2">
            <i class="bi bi-person-heart"></i>
            <h3 class="h6 mt-3">Proximidade</h3>
            <p class="small text-secondary mb-0">Atendimento humanizado, com escuta atenta antes de qualquer definição de estratégia.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="valor-card reveal reveal-delay-3">
            <i class="bi bi-graph-up-arrow"></i>
            <h3 class="h6 mt-3">Dedicação técnica</h3>
            <p class="small text-secondary mb-0">Estudo aprofundado de cada processo para construir a melhor tese jurídica possível.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="cta-block reveal">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <h2 class="h2">Vamos conversar sobre o seu caso?</h2>
            <p class="mb-0">Marque uma conversa inicial e entenda, sem compromisso, quais são as opções jurídicas disponíveis para você.</p>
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
