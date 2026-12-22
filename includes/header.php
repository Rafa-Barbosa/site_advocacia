<?php
/**
 * Cabeçalho global: <head> + navbar.
 * Cada página deve definir, ANTES de incluir este arquivo:
 *   $base            'ex.: "" na raiz, "../" dentro de /areas'
 *   $pageTitle        título único da página (sem o nome do site, adicionado abaixo)
 *   $pageDescription  meta description única (até ~155 caracteres)
 *   $canonicalPath    caminho canônico a partir da raiz do site, ex.: '/', '/sobre.php'
 *   $activeMenu       (opcional) chave do item ativo no menu: home|sobre|areas|contato
 *   $extraSchema      (opcional) string JSON-LD adicional (Service/FAQ) para a página
 */
require_once __DIR__ . '/config.php';

$base = $base ?? '';
$pageTitle = ($pageTitle ?? '') !== '' ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' - ' . SITE_SLOGAN;
$pageDescription = $pageDescription ?? 'Postal Advocacia: escritório especializado em Direito de Trânsito, Cível, Previdenciário e da Saúde em Canoas/RS. Atendimento próximo, ético e resolutivo.';
$canonicalPath = $canonicalPath ?? '/';
$canonicalUrl = rtrim(SITE_URL, '/') . $canonicalPath;
$ogImage = $ogImage ?? rtrim(SITE_URL, '/') . '/assets/img/logo.png';
$activeMenu = $activeMenu ?? '';
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
<meta name="robots" content="index, follow">
<meta name="author" content="<?= SITE_NAME ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= SITE_NAME ?>">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
<meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
<meta property="og:locale" content="pt_BR">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($pageDescription) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

<link rel="icon" type="image/png" href="<?= $base ?>assets/img/logo.png">
<link rel="apple-touch-icon" href="<?= $base ?>assets/img/logo.png">

<!-- Fontes -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">

<!-- Schema.org: LegalService -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LegalService",
  "name": "<?= SITE_NAME ?>",
  "alternateName": "<?= SITE_SLOGAN ?>",
  "image": "<?= htmlspecialchars($ogImage) ?>",
  "url": "<?= SITE_URL ?>",
  "telephone": "<?= PHONE_TEL ?>",
  "email": "<?= EMAIL_CONTATO ?>",
  "priceRange": "$$",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "<?= ENDERECO_LOGRADOURO ?>",
    "addressLocality": "Canoas",
    "addressRegion": "RS",
    "postalCode": "<?= ENDERECO_CEP ?>",
    "addressCountry": "BR"
  },
  "areaServed": {
    "@type": "City",
    "name": "Canoas"
  },
  "sameAs": ["<?= INSTAGRAM_URL ?>"],
  "founder": {
    "@type": "Person",
    "name": "<?= LAWYER_NAME ?>"
  }
}
</script>
<?php if (!empty($extraSchema)): ?>
<script type="application/ld+json">
<?= $extraSchema ?>
</script>
<?php endif; ?>
</head>
<body>

<a class="visually-hidden-focusable skip-link" href="#conteudo-principal">Pular para o conteúdo principal</a>

<?php require __DIR__ . '/nav.php'; ?>
