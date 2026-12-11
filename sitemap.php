<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$pages = ['' => '1.0', 'programs' => '0.9', 'join' => '0.8', 'about' => '0.6', 'faq' => '0.6', 'contact' => '0.5',
          'privacy' => '0.2', 'terms' => '0.2'];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $path => $prio) {
    $file = __DIR__ . '/' . ($path === '' ? 'index' : $path) . '.php';
    $mod = is_file($file) ? date('Y-m-d', filemtime($file)) : date('Y-m-d');
    echo '  <url><loc>' . e(abs_url($path)) . '</loc><lastmod>' . $mod . '</lastmod><priority>' . $prio . "</priority></url>\n";
}
echo '</urlset>';
