<?php
require __DIR__ . '/includes/bootstrap.php';
$page = ['title' => 'Privacy notice', 'description' => 'Privacy notice for ' . setting('site_name', 'Child’s Play GTA') . '.', 'path' => 'privacy', 'nav' => ''];
$legal = ['eyebrow' => 'Legal', 'title' => 'Privacy notice', 'intro' => setting('site_name', 'Child’s Play GTA'), 'html' => t_paragraphs('privacy.body')];
require __DIR__ . '/includes/legal_page.php';
