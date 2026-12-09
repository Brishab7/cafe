<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

$cafeName = setting('cafe_name', 'POKHARA CAFE');
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $cafeName : $cafeName . ' — Specialty Coffee & Minimalist Cafe in Pokhara';
$metaDesc = $metaDesc ?? 'Pokhara Cafe is a white-themed specialty cafe in Pokhara, Nepal offering handcrafted coffee, artisanal bakery, desserts, and table reservations.';
$canonicalUrl = url(ltrim($_SERVER['PHP_SELF'], '/'));
$ogImage = url('assets/images/banners/hero-cafe.webp');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($metaDesc) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaDesc) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/responsive.css')) ?>">

    <!-- LocalBusiness / Cafe Structured Data -->
    <script type="application/ld+json">
    <?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CafeOrCoffeeShop',
        'name' => $cafeName,
        'url' => url(),
        'telephone' => setting('phone'),
        'email' => setting('email'),
        'servesCuisine' => ['Coffee', 'Bakery', 'Desserts', 'Cafe'],
        'priceRange' => 'NPR',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => setting('address'),
            'addressLocality' => 'Pokhara',
            'addressRegion' => 'Gandaki',
            'addressCountry' => 'NP'
        ],
        'openingHours' => setting('opening_hours'),
        'sameAs' => array_values(array_filter([setting('instagram_url'), setting('facebook_url')]))
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
    </script>
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>