<?php
require_once __DIR__ . '/site.php';
$pageTitle = $pageTitle ?? $site['name'] . ' — ' . $site['identity'];
$pageDescription = $pageDescription ?? $site['description'];
$activePage = $activePage ?? basename($_SERVER['SCRIPT_NAME']);
$pagePath = basename($_SERVER['SCRIPT_NAME']);
$canonical = 'https://www.dr-brucegrant.com/' . ($pagePath === 'index.php' ? '' : $pagePath);
$practiceId = 'https://www.dr-brucegrant.com/#practice';
$personId = 'https://www.dr-brucegrant.com/#dr-bruce-grant';
$websiteId = 'https://www.dr-brucegrant.com/#website';
$pageId = $canonical . '#webpage';
$mainLocation = $locations[0];
$secondLocation = $locations[1];
$openingHours = array_map(static function (array $hours): array {
    return [
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => array_map(static fn (string $day): string => 'https://schema.org/' . $day, $hours['days']),
        'opens' => $hours['opens'],
        'closes' => $hours['closes'],
    ];
}, $mainLocation['hoursStructured'] ?? []);
$structuredData = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'url' => 'https://www.dr-brucegrant.com/',
            'name' => $site['name'],
            'publisher' => ['@id' => $practiceId],
        ],
        [
            '@type' => 'WebPage',
            '@id' => $pageId,
            'url' => $canonical,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'isPartOf' => ['@id' => $websiteId],
            'about' => ['@id' => $practiceId],
            'mainEntity' => ['@id' => $practiceId],
        ],
        [
            '@type' => 'MedicalClinic',
            '@id' => $practiceId,
            'name' => $site['name'],
            'description' => $site['description'],
            'url' => 'https://www.dr-brucegrant.com/',
            'logo' => 'https://www.dr-brucegrant.com/assets/dr-bruce-grant-logo.png',
            'telephone' => '+27 31 563 1314',
            'email' => $site['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '75 Adelaide Tambo Drive / Kensington Drive',
                'addressLocality' => 'Durban North',
                'addressRegion' => 'KwaZulu-Natal',
                'postalCode' => '4051',
                'addressCountry' => 'ZA',
            ],
            'openingHoursSpecification' => $openingHours,
            'hasMap' => $mainLocation['map'],
            'sameAs' => [$site['facebook'], $site['instagram']],
            'employee' => ['@id' => $personId],
            'location' => ['@id' => 'https://www.dr-brucegrant.com/#northwood-location'],
        ],
        [
            '@type' => 'MedicalClinic',
            '@id' => 'https://www.dr-brucegrant.com/#northwood-location',
            'name' => 'Dr Bruce Grant at Northwood Sports Medicine Centre',
            'url' => 'https://www.dr-brucegrant.com/contact.php',
            'parentOrganization' => ['@id' => $practiceId],
            'telephone' => '+27 31 564 7675',
            'email' => $secondLocation['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '47 Mackeurtan Drive, c/o Northwood Boys High School',
                'addressLocality' => 'Durban North',
                'addressRegion' => 'KwaZulu-Natal',
                'addressCountry' => 'ZA',
            ],
            'hasMap' => $secondLocation['map'],
        ],
        [
            '@type' => 'Person',
            '@id' => $personId,
            'name' => 'Dr Bruce Grant',
            'jobTitle' => 'Chiropractor',
            'description' => 'Chiropractor practising in Durban North.',
            'url' => 'https://www.dr-brucegrant.com/about-dr-grant.php',
            'worksFor' => ['@id' => $practiceId],
        ],
    ],
];
?><!doctype html>
<html lang="en-ZA">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="theme-color" content="#1b2a41">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <link rel="icon" type="image/png" href="/assets/dr-bruce-grant-logo.png">
  <link rel="apple-touch-icon" href="/assets/dr-bruce-grant-logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/styles.css">
  <script type="application/ld+json">
  <?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?>
  </script>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<div class="topline"><div class="container topline-inner"><span>Since 2006 · Chiropractor, Durban North</span><a href="<?= e(wa_url($site)) ?>" target="_blank" rel="noopener"><?= whatsapp_icon() ?><?= e($site['cell']) ?></a></div></div>
<header class="site-header" data-header>
  <div class="container nav-shell">
    <a class="brand" href="/index.php" aria-label="Dr Bruce Grant home"><img class="brand-logo" src="/assets/dr-bruce-grant-logo-transparent.png" alt="Dr Bruce Grant Chiropractor"></a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-menu-toggle><span></span><span></span><span></span><em>Menu</em></button>
    <nav class="site-nav" id="site-nav" aria-label="Primary navigation" data-nav>
      <a href="/index.php" class="<?= is_active($activePage, ['index.php']) ?>">Home</a>
      <a href="/conditions.php" class="<?= is_active($activePage, ['conditions.php','back-pain-sciatica.php','neck-pain-headaches.php','sports-injuries.php','pregnancy-care.php','babies-children.php','car-accident-whiplash.php','joint-pain.php']) ?>">Conditions</a>
      <a href="/how-we-treat.php" class="<?= is_active($activePage, ['how-we-treat.php','chiropractic-adjustments.php','corrective-spinal-care.php','rehabilitation.php','soft-tissue.php','shockwave-therapy.php']) ?>">How we treat</a>
      <a href="/first-visit.php" class="<?= is_active($activePage, ['first-visit.php','what-to-expect.php','fees-medical-aid.php','faq.php','clinic-tour.php']) ?>">First visit</a>
      <a href="/about-dr-grant.php" class="<?= is_active($activePage, ['about-dr-grant.php','referring-professionals.php']) ?>">About</a>
      <a href="/contact.php" class="<?= is_active($activePage, ['contact.php','contact-dr-bruce-grant.php']) ?>">Contact</a>
      <a class="button button-small button-dark" href="<?= e($site['booking']) ?>" target="_blank" rel="noopener">Book online <span aria-hidden="true">↗</span></a>
    </nav>
  </div>
</header>
<main id="main-content">
