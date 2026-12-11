<?php
require __DIR__ . '/includes/bootstrap.php';
$page = ['title' => 'Terms & conditions', 'description' => 'Terms & conditions for ' . setting('site_name', 'Child’s Play GTA') . '.', 'path' => 'terms', 'nav' => ''];
$legal = ['eyebrow' => 'Legal', 'title' => 'Terms & conditions', 'intro' => setting('site_name', 'Child’s Play GTA'), 'html' => t_paragraphs('terms.body')];
require __DIR__ . '/includes/legal_page.php';
