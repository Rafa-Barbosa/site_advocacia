<?php
$base = '../';
$pageTitle = 'Advogado de Trânsito em Canoas/RS — Recurso de Multa e Suspensão de CNH';
$pageDescription = 'Advogado especialista em Direito de Trânsito em Canoas/RS: recurso de multa, defesa em suspensão e cassação da CNH, excesso de pontos e indenização por acidentes. Fale conosco.';
$canonicalPath = '/areas/direito-de-transito.php';
$activeMenu = 'areas';
$extraSchema = <<<JSON
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Recebi uma notificação de suspensão da CNH. O que eu faço?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "É fundamental verificar o prazo para apresentar defesa prévia ou recurso, pois o processo administrativo de trânsito tem etapas com prazos curtos. Procure um advogado de trânsito o quanto antes para avaliar os fundamentos da notificação e a melhor estratégia de defesa."
      }
    },
    {
      "@type": "Question",
      "name": "É possível recorrer de uma multa de trânsito mesmo depois do prazo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Cada etapa do processo (defesa prévia, recurso à JARI e recurso ao CETRAN) tem prazo próprio. Perder um prazo pode limitar as opções de defesa, mas ainda podem existir alternativas dependendo do estágio do processo. O ideal é buscar orientação jurídica assim que a notificação for recebida."
      }
    },
    {
      "@type": "Question",
      "name": "Quantos pontos na CNH geram suspensão do direito de dirigir?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A suspensão pode ocorrer por excesso de pontuação na carteira ou por infrações consideradas gravíssimas com previsão de suspensão direta, como dirigir sob efeito de álcool ou em velocidade muito acima do permitido. Um advogado pode avaliar se há irregularidades na autuação que permitam contestar a penalidade."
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
        <span class="active">Direito de Trânsito</span>
      </nav>
      <h1>Direito de Trânsito</h1>
      <p class="mb-0" style="max-width:680px; color:#dce4f7;">Defesa técnica e ágil para proteger sua CNH, seu patrimônio e o seu direito de ir e vir.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-8">

          <div class="reveal">
            <span class="section-title-tag">Sobre a área</span>
            <h2 class="h3">Por que contar com um advogado de trânsito?</h2>
            <p class="text-secondary">O processo administrativo de trânsito é regido por prazos curtos e regras técnicas específicas do Código de Trânsito Brasileiro (CTB). Um erro de preenchimento, uma autuação irregular ou a perda de um prazo podem ser decisivos para o resultado do seu caso. A Postal Advocacia acompanha cada etapa — da notificação de autuação até o julgamento final — para que você não perca nenhuma oportunidade de defesa.</p>
          </div>

          <div class="mt-5 reveal">
            <span class="section-title-tag">Problemas que resolvemos</span>
            <h2 class="h3 mb-4">Como podemos te ajudar</h2>
            <ul class="problema-lista list-unstyled">
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Suspensão do direito de dirigir:</strong> defesa contra a suspensão por excesso de pontos ou infração gravíssima com previsão de suspensão direta.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Cassação da CNH:</strong> recurso técnico contra a cassação da carteira de habilitação.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Recurso de multas:</strong> defesa prévia, recurso à JARI (Junta Administrativa de Recursos de Infrações) e recurso ao CETRAN.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Excesso de pontos na carteira:</strong> revisão de autuações que levaram à pontuação questionável.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Embriaguez ao volante:</strong> defesa técnica em autuações e processos relacionados ao artigo 165 do CTB.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Acidentes de trânsito:</strong> ações de indenização por danos materiais, morais e corporais.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Multas aplicadas de forma irregular:</strong> contestação de autuações sem embasamento técnico ou com vícios formais.</div></li>
            </ul>
          </div>

          <div class="mt-5 reveal">
            <span class="section-title-tag">Como funciona o recurso</span>
            <h2 class="h3 mb-4">As três etapas do recurso de trânsito</h2>
            <div class="row g-4">
              <div class="col-md-4">
                <div class="step-item">
                  <div class="step-number">1</div>
                  <h3 class="h6">Defesa Prévia</h3>
                  <p class="text-secondary small">Primeira contestação, apresentada antes da aplicação da penalidade.</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="step-item">
                  <div class="step-number">2</div>
                  <h3 class="h6">Recurso à JARI</h3>
                  <p class="text-secondary small">Análise por um colegiado administrativo especializado em infrações de trânsito.</p>
                </div>
              </div>
              <div class="col-md-4">
                <div class="step-item">
                  <div class="step-number">3</div>
                  <h3 class="h6">Recurso ao CETRAN</h3>
                  <p class="text-secondary small">Segunda instância administrativa, última fase antes da via judicial.</p>
                </div>
              </div>
            </div>
            <p class="text-secondary small mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>Cada etapa tem prazo próprio e específico — por isso a orientação jurídica deve começar assim que a notificação é recebida.</p>
          </div>

        </div>

        <div class="col-lg-4">
          <div class="cta-block reveal position-sticky" style="top:100px;">
            <h2 class="h4">Não perca o prazo do seu recurso</h2>
            <p class="small">Envie sua notificação e receba uma orientação inicial sobre o seu caso.</p>
            <a href="<?= whatsapp_link('Olá! Recebi uma notificação de trânsito e preciso de orientação jurídica.') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mt-2">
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
        <h2 class="section-title">Perguntas frequentes sobre Direito de Trânsito</h2>
      </div>
      <div class="accordion mt-4 reveal" id="faqTransito" style="max-width:860px; margin:0 auto;">
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Recebi uma notificação de suspensão da CNH. O que eu faço?</button></h3>
          <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqTransito">
            <div class="accordion-body text-secondary">É fundamental verificar o prazo para apresentar defesa prévia ou recurso, pois o processo administrativo tem etapas com prazos curtos. Procure orientação jurídica assim que receber a notificação.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">É possível recorrer de uma multa mesmo depois do prazo?</button></h3>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqTransito">
            <div class="accordion-body text-secondary">Cada etapa (defesa prévia, JARI e CETRAN) tem prazo próprio. Perder um prazo pode limitar as opções, mas dependendo do estágio do processo ainda podem existir alternativas. Busque orientação assim que possível.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Quantos pontos na CNH geram suspensão?</button></h3>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqTransito">
            <div class="accordion-body text-secondary">A suspensão pode ocorrer por excesso de pontuação ou por infrações gravíssimas com previsão de suspensão direta, como embriaguez ao volante. É possível avaliar se há irregularidades na autuação que permitam contestar a penalidade.</div>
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
            <h2 class="h2">Proteja sua CNH antes que seja tarde</h2>
            <p class="mb-0">Envie sua notificação pelo WhatsApp e receba uma primeira orientação sobre o seu caso.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="<?= whatsapp_link('Olá! Recebi uma notificação de trânsito e preciso de orientação jurídica.') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg px-4 py-3">
              <i class="bi bi-whatsapp"></i> Falar no WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require '../../includes/footer.php'; ?>
