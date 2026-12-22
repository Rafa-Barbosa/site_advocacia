<?php
$base = '../';
$pageTitle = 'Advogado Previdenciário em Canoas/RS — Aposentadoria e Benefícios do INSS';
$pageDescription = 'Advogado especialista em Direito Previdenciário em Canoas/RS: aposentadoria, revisão de benefícios, auxílio-doença, BPC/LOAS e recursos contra o INSS.';
$canonicalPath = '/areas/direito-previdenciario.php';
$activeMenu = 'areas';
$extraSchema = <<<JSON
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "O INSS negou meu benefício. Ainda posso recorrer?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Sim. É possível apresentar recurso administrativo contra a decisão do INSS e, se necessário, ingressar com ação judicial para garantir o benefício, desde que os requisitos legais estejam preenchidos."
      }
    },
    {
      "@type": "Question",
      "name": "Como saber se tenho direito a revisar minha aposentadoria?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Muitos benefícios são calculados com valores abaixo do devido por erro em contribuições não computadas ou em regras de cálculo. Uma análise do histórico contributivo (CNIS) e da carta de concessão permite identificar se há valores a recuperar."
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
        <span class="active">Direito Previdenciário</span>
      </nav>
      <h1>Direito Previdenciário</h1>
      <p class="mb-0" style="max-width:680px; color:#dce4f7;">Segurança para o seu futuro: aposentadoria, benefícios e defesa perante o INSS.</p>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-8">

          <div class="reveal">
            <span class="section-title-tag">Sobre a área</span>
            <h2 class="h3">Garantindo o benefício que você contribuiu para receber</h2>
            <p class="text-secondary">Aposentadorias negadas, benefícios calculados abaixo do devido e perícias mal avaliadas são situações comuns no relacionamento com o INSS. A Postal Advocacia analisa seu histórico contributivo, identifica o melhor tipo de benefício e conduz o processo administrativo ou judicial necessário para assegurar seus direitos previdenciários.</p>
          </div>

          <div class="mt-5 reveal">
            <span class="section-title-tag">Problemas que resolvemos</span>
            <h2 class="h3 mb-4">Como podemos te ajudar</h2>
            <ul class="problema-lista list-unstyled">
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Aposentadoria por idade, tempo de contribuição e especial:</strong> planejamento e requerimento do benefício mais vantajoso.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Revisão de benefícios:</strong> recálculo de aposentadorias e pensões concedidas com valores abaixo do devido.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Auxílio-doença e aposentadoria por invalidez:</strong> recurso contra perícias que negaram o benefício.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>BPC/LOAS:</strong> benefício assistencial para idosos e pessoas com deficiência em situação de vulnerabilidade.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Pensão por morte:</strong> requerimento e defesa dos direitos de dependentes.</div></li>
              <li><i class="bi bi-check-circle-fill"></i> <div><strong>Recursos administrativos e judiciais contra o INSS:</strong> atuação em todas as instâncias necessárias.</div></li>
            </ul>
          </div>

        </div>

        <div class="col-lg-4">
          <div class="cta-block reveal position-sticky" style="top:100px;">
            <h2 class="h4">Benefício negado pelo INSS?</h2>
            <p class="small">Envie seus dados e descubra se você tem direito a recorrer ou revisar seu benefício.</p>
            <a href="<?= whatsapp_link('Olá! Preciso de orientação sobre um benefício do INSS.') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mt-2">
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
        <h2 class="section-title">Perguntas frequentes sobre Direito Previdenciário</h2>
      </div>
      <div class="accordion mt-4 reveal" id="faqPrev" style="max-width:860px; margin:0 auto;">
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqp1">O INSS negou meu benefício. Ainda posso recorrer?</button></h3>
          <div id="faqp1" class="accordion-collapse collapse show" data-bs-parent="#faqPrev">
            <div class="accordion-body text-secondary">Sim. É possível apresentar recurso administrativo e, se necessário, ação judicial para garantir o benefício, desde que os requisitos legais estejam preenchidos.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqp2">Como saber se tenho direito a revisar minha aposentadoria?</button></h3>
          <div id="faqp2" class="accordion-collapse collapse" data-bs-parent="#faqPrev">
            <div class="accordion-body text-secondary">Uma análise do histórico contributivo (CNIS) e da carta de concessão permite identificar se há contribuições não computadas ou erros de cálculo que gerem valores a recuperar.</div>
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
            <h2 class="h2">Garanta o benefício que é seu por direito</h2>
            <p class="mb-0">Fale com a Postal Advocacia e receba uma análise inicial do seu caso previdenciário.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="<?= whatsapp_link('Olá! Preciso de orientação sobre um benefício do INSS.') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg px-4 py-3">
              <i class="bi bi-whatsapp"></i> Falar no WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require '../../includes/footer.php'; ?>
