<?php
$base = '../';
$pageTitle = 'Advogado de Direito da Saúde em Canoas/RS — Plano de Saúde e SUS';
$pageDescription = 'Advogado especialista em Direito da Saúde em Canoas/RS: negativa de cirurgia, tratamento ou medicamento por plano de saúde, reajuste abusivo e fornecimento pelo SUS.';
$canonicalPath = '/areas/direito-da-saude.php';
$activeMenu = 'areas';
$extraSchema = <<<JSON
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "O plano de saúde negou minha cirurgia. O que posso fazer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Negativas de cobertura para procedimentos indicados por médico costumam ser questionáveis. É possível buscar a reversão administrativa junto à operadora e, caso necessário, ação judicial com pedido de urgência para garantir o procedimento."
      }
    },
    {
      "@type": "Question",
      "name": "É possível obrigar o SUS a fornecer um medicamento de alto custo?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sim, em muitos casos é possível pleitear judicialmente o fornecimento de medicamentos e tratamentos pelo poder público quando há prescrição médica e a negativa administrativa coloca a saúde do paciente em risco."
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
        <span class="active">Direito da Saúde</span>
      </nav>
      <h1>Direito da Saúde</h1>
      <p class="mb-0" style="max-width:680px; color:#dce4f7;">Defendendo o seu direito de acesso a tratamentos, cirurgias e medicamentos.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-8">

          <div class="reveal">
            <span class="section-title-tag">Sobre a área</span>
            <h2 class="h3">Quando a saúde não pode esperar</h2>
            <p class="text-secondary">A negativa de cobertura por planos de saúde ou pelo poder público costuma ocorrer justamente nos momentos mais delicados. A Postal Advocacia atua com agilidade para reverter negativas indevidas, inclusive com pedidos de urgência (liminares), garantindo o acesso do paciente ao tratamento prescrito por seu médico.</p>
          </div>

          <div class="mt-5 reveal">
            <span class="section-title-tag">Problemas que resolvemos</span>
            <h2 class="h3 mb-4">Como podemos te ajudar</h2>
            <ul class="problema-lista list-unstyled">
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Negativa de cirurgia ou procedimento:</strong> reversão de recusas de cobertura por planos de saúde.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Negativa de medicamentos e tratamentos:</strong> fornecimento pelo plano de saúde ou pelo SUS, inclusive medicamentos de alto custo.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Reajuste abusivo de mensalidade:</strong> contestação de reajustes acima do permitido, especialmente por mudança de faixa etária.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Cancelamento indevido de plano:</strong> defesa contra rescisões unilaterais irregulares.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Home care e internação domiciliar:</strong> garantia de continuidade de tratamento fora do ambiente hospitalar.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Erro médico e responsabilidade civil na saúde:</strong> avaliação de indenização por falhas no atendimento.</div></li>
            </ul>
          </div>

        </div>

        <div class="col-lg-4">
          <div class="cta-block reveal position-sticky" style="top:100px;">
            <h2 class="h4">Tratamento negado?</h2>
            <p class="small">Casos de saúde exigem agilidade. Fale agora com a Postal Advocacia.</p>
            <a href="<?= whatsapp_link('Olá! Meu plano de saúde negou um procedimento e preciso de ajuda urgente.') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mt-2">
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
        <h2 class="section-title">Perguntas frequentes sobre Direito da Saúde</h2>
      </div>
      <div class="accordion mt-4 reveal" id="faqSaude" style="max-width:860px; margin:0 auto;">
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqs1">O plano de saúde negou minha cirurgia. O que posso fazer?</button></h3>
          <div id="faqs1" class="accordion-collapse collapse show" data-bs-parent="#faqSaude">
            <div class="accordion-body text-secondary">Negativas para procedimentos indicados por médico costumam ser questionáveis. É possível buscar reversão administrativa e, se necessário, ação judicial com pedido de urgência.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqs2">É possível obrigar o SUS a fornecer um medicamento de alto custo?</button></h3>
          <div id="faqs2" class="accordion-collapse collapse" data-bs-parent="#faqSaude">
            <div class="accordion-body text-secondary">Sim, em muitos casos é possível pleitear judicialmente o fornecimento de medicamentos quando há prescrição médica e a negativa administrativa coloca a saúde do paciente em risco.</div>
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
            <h2 class="h2">Seu direito à saúde não pode esperar</h2>
            <p class="mb-0">Fale agora com a Postal Advocacia e entenda as opções para garantir seu tratamento.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="<?= whatsapp_link('Olá! Meu plano de saúde negou um procedimento e preciso de ajuda urgente.') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg px-4 py-3">
              <i class="bi bi-whatsapp"></i> Falar no WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require '../../includes/footer.php'; ?>
