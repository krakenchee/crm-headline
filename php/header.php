<?php
require_once __DIR__ . '/../php/config.php';
$csrf = csrf_token();
$currentPage = $currentPage ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#2563EB">

  <title><?= htmlspecialchars($pageTitle ?? 'CRM4Retail — CRM для роста продаж в рознице') ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDesc ?? 'CRM4Retail — система управления клиентами для розничных магазинов. Сегментация, бонусная программа, автоматические акции и подсказки кассирам.') ?>">
  <meta name="keywords" content="CRM для розницы, CRM магазин, бонусная программа, сегментация клиентов, увеличение продаж">
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle ?? 'CRM4Retail') ?>">
  <meta property="og:description" content="CRM-система для розничных магазинов. Увеличьте продажи с помощью анализа клиентов.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= SITE_URL ?>">
  <link rel="canonical" href="<?= SITE_URL . '/' . htmlspecialchars($currentPage) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="/crm4retail/css/style.css">

  <script>
    // Pass CSRF to JS
    window.csrfToken = '<?= $csrf ?>';
  </script>
</head>
<body>

<!-- Hidden CSRF for forms -->
<input type="hidden" id="csrf-global" name="csrf_token" value="<?= $csrf ?>">

<!-- Navigation -->
<nav class="nav" id="nav">
  <div class="container">
    <div class="nav__inner">
      <a href="/crm4retail/" class="nav__logo">
        <div class="nav__logo-icon">C4</div>
        <span class="nav__logo-text">CRM<span>4</span>Retail</span>
      </a>

      <ul class="nav__menu">
        <li><a href="/crm4retail/for-whom.php" class="nav__link <?= $currentPage === 'for-whom' ? 'active' : '' ?>">Для кого</a></li>
        <li><a href="/crm4retail/cases.php" class="nav__link <?= $currentPage === 'cases' ? 'active' : '' ?>">Кейсы</a></li>
        <li><a href="/crm4retail/pricing.php" class="nav__link <?= $currentPage === 'pricing' ? 'active' : '' ?>">Цены</a></li>
      </ul>

      <div class="nav__actions">
        <button class="btn btn-ghost btn-sm" onclick="openModal('modal-callback')">Обратный звонок</button>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-demo')">Получить демо</button>
      </div>

      <button class="nav__burger" aria-label="Меню">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>
