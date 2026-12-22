<?php
$base = '../';
$pageTitle = 'Advogado Cível em Canoas/RS — Contratos, Cobranças e Indenizações';
$pageDescription = 'Advogado especialista em Direito Cível em Canoas/RS: contratos, cobrança indevida, negativação no SPC/Serasa e indenização por danos morais e materiais.';
$canonicalPath = '/areas/direito-civil.php';
$activeMenu = 'areas';
$extraSchema = <<<JSON
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Meu nome foi negativado indevidamente. Posso ser indenizado?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sim. A inclusão indevida do nome em cadastros de restrição de crédito, como SPC e Serasa, pode gerar direito a indenização por danos morais, além do cancelamento da negativação. É preciso analisar a documentação para confirmar a irregularidade."
      }
    },
    {
      "@type": "Question",
      "name": "Posso contestar uma cobrança que considero indevida?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sim, é possível contestar cobranças indevidas, seja por meio de notificação extrajudicial, seja por ação judicial, incluindo pedido de restituição em dobro quando previsto em lei."
      }
    }
  ]
}
JSON;
require '../../includes/header.php';
?>

<main id="conteudo-principal">

  <section class="page-header">
    <div class="container">
      <nav class="breadcrumb-pa small mb-2">
        <a href="../index.php">Início</a> <span class="mx-1">/</span>
        <a href="../areas-de-atuacao.php">Áreas de Atuação</a> <span class="mx-1">/</span>
        <span class="active">Direito Cível</span>
      </nav>
      <h1>Direito Cível</h1>
      <p class="mb-0" style="max-width:680px; color:#dce4f7;">Soluções jurídicas para contratos, cobranças indevidas e indenizações do dia a dia.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-8">

          <div class="reveal">
            <span class="section-title-tag">Sobre a área</span>
            <h2 class="h3">Proteção jurídica para as relações civis do cotidiano</h2>
            <p class="text-secondary">O Direito Cível está presente em praticamente todas as relações da vida em sociedade: contratos, compras, cobranças, vizinhança e responsabilidade por danos. Quando um direito é desrespeitado, é possível buscar reparação de forma extrajudicial ou judicial. A Postal Advocacia atua com foco em soluções rápidas e, quando necessário, em ações judiciais bem fundamentadas.</p>
          </div>

          <div class="mt-5 reveal">
            <span class="section-title-tag">Problemas que resolvemos</span>
            <h2 class="h3 mb-4">Como podemos te ajudar</h2>
            <ul class="problema-lista list-unstyled">
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Negativação indevida:</strong> exclusão do nome do SPC/Serasa e indenização por danos morais.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Cobrança indevida:</strong> contestação de valores cobrados de forma irregular ou abusiva.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Indenização por danos morais e materiais:</strong> reparação por prejuízos causados por terceiros ou empresas.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Análise e elaboração de contratos:</strong> revisão de cláusulas antes da assinatura, evitando prejuízos futuros.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Ações de cobrança:</strong> recuperação de valores devidos por terceiros.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Questões condominiais e de vizinhança:</strong> conflitos relacionados a imóveis e convivência.</div></li>
            </ul>
          </div>

        </div>

        <div class="col-lg-4">
          <div class="cta-block reveal position-sticky" style="top:100px;">
            <h2 class="h4">Teve um direito desrespeitado?</h2>
            <p class="small">Conte seu caso e receba uma orientação inicial sobre as possibilidades jurídicas.</p>
            <a href="<?= whatsapp_link('Olá! Preciso de orientação sobre uma questão cível.') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mt-2">
              <i class="bi bi-whatsapp"></i> Falar no WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-light">
    <div class="container">
      <div class="text-center mx-auto reveal" style="max-width:720px;">
        <span class="section-title-tag">Dúvidas frequentes</span>
        <h2 class="section-title">Perguntas frequentes sobre Direito Cível</h2>
      </div>
      <div class="accordion mt-4 reveal" id="faqCivil" style="max-width:860px; margin:0 auto;">
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqc1">Meu nome foi negativado indevidamente. Posso ser indenizado?</button></h3>
          <div id="faqc1" class="accordion-collapse collapse show" data-bs-parent="#faqCivil">
            <div class="accordion-body text-secondary">Sim. A inclusão indevida do nome em cadastros como SPC e Serasa pode gerar direito a indenização por danos morais, além do cancelamento da negativação, após análise da documentação.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqc2">Posso contestar uma cobrança que considero indevida?</button></h3>
          <div id="faqc2" class="accordion-collapse collapse" data-bs-parent="#faqCivil">
            <div class="accordion-body text-secondary">Sim, é possível contestar cobranças indevidas por notificação extrajudicial ou ação judicial, incluindo pedido de restituição em dobro quando previsto em lei.</div>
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
            <h2 class="h2">Fale com quem entende do assunto</h2>
            <p class="mb-0">Conte sua situação e descubra como podemos ajudar a resolver o seu problema.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="<?= whatsapp_link('Olá! Preciso de orientação sobre uma questão cível.') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg px-4 py-3">
              <i class="bi bi-whatsapp"></i> Falar no WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require '../../includes/footer.php'; ?>
