<?php
/**
 * Public <head> + opening <body>.
 * Expects $page = [
 *   'title' => 'Page title', 'description' => '...', 'path' => 'programs',
 *   'nav' => 'programs', 'schema' => [ ...JSON-LD... ], 'noindex' => false,
 * ];
 */
defined('CPG') or exit;

$page = $page ?? [];
$siteName = setting('site_name', 'Child’s Play GTA');
$fullTitle = !empty($page['title']) ? $page['title'] . ' | ' . $siteName : $siteName . ' — Kids’ Programs in the GTA';
$desc = $page['description'] ?? t_raw('home.meta_description');
$canonical = abs_url($page['path'] ?? '');
$gaId = preg_replace('/[^A-Z0-9\-]/i', '', setting('ga_measurement_id'));
$pixelId = preg_replace('/[^0-9]/', '', setting('meta_pixel_id'));
?><!doctype html>
<html lang="en-CA">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (!empty($page['noindex'])): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<meta name="theme-color" content="#EE6A3F">
<?php if ($gsv = preg_replace('/[^A-Za-z0-9_\-]/', '', setting('google_site_verification'))): ?><meta name="google-site-verification" content="<?= e($gsv) ?>"><?php endif; ?>
<?php if ($bsv = preg_replace('/[^A-Za-z0-9_\-]/', '', setting('bing_site_verification'))): ?><meta name="msvalidate.01" content="<?= e($bsv) ?>"><?php endif; ?>

<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($page['title'] ?? $siteName) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(abs_url('assets/images/og-image.png')) ?>">
<meta property="og:locale" content="en_CA">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" href="<?= asset('images/favicon.png') ?>" type="image/png">
<link rel="apple-touch-icon" href="<?= asset('images/apple-touch-icon.png') ?>">
<link href="<?= asset('vendor/fonts.css') ?>" rel="stylesheet">
<link href="<?= asset('vendor/bootstrap.min.css') ?>" rel="stylesheet">
<link href="<?= asset('css/site.css') ?>" rel="stylesheet">

<script>
  window.CPG = {
    gaId: <?= json_encode($gaId) ?>,
    pixelId: <?= json_encode($pixelId) ?>,
    csrf: <?= json_encode(csrf_token()) ?>
  };
</script>
<?php if (!empty($page['schema'])): ?>
<script type="application/ld+json"><?= json_encode($page['schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?>
</head>
<body class="<?= e($page['body_class'] ?? '') ?>">
<a class="skip-link" href="#main">Skip to main content</a>
<?php require APP_ROOT . '/includes/nav.php'; ?>
<main id="main">
