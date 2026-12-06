<?php
$tr = session()->get('starter_locale') === 'tr';
$t = static fn(string $en, string $turkish): string => $tr ? $turkish : $en;
?>
<!doctype html>
<html lang="<?= $tr ? 'tr' : 'en' ?>" data-bs-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>CI4 Starter Kit | <?= esc($t('Dashboard','Yönetim paneli')) ?></title>
<script src="<?= esc(base_url('starter/theme.js'), 'attr') ?>" defer></script>
<link rel="stylesheet" href="<?= esc(base_url('starter/dashboard.css'), 'attr') ?>">
</head>
<body>
<div class="shell">
<aside class="sidebar">
<a class="brand" href="<?= esc(site_url('dashboard'), 'attr') ?>"><span class="logo">CI</span><span>Starter Kit<small>WORKSPACE</small></span></a>
<nav aria-label="<?= esc($t('Main navigation','Ana menü'),'attr') ?>">
<div class="nav-label"><?= esc($t('WORKSPACE','ÇALIŞMA ALANI')) ?></div>
<a class="nav-item active" aria-current="page" href="<?= esc(site_url('dashboard'),'attr') ?>"><?= esc($t('Overview','Genel bakış')) ?></a>
<?php if (auth()->user()->inGroup('admin')): ?>
<a class="nav-item" href="<?= esc(site_url('admin/users'),'attr') ?>"><?= esc($t('Users','Kullanıcılar')) ?></a>
<?php endif ?>
<a class="nav-item" href="<?= esc(site_url('api/health'),'attr') ?>"><?= esc($t('System health','Sistem durumu')) ?></a>
</nav>
<div class="side-foot">CI4 STARTER KIT<br><small>v0.2.0 · Preview</small></div>
</aside>
<div class="workspace">
<header class="topbar"><span><?= esc($t('Workspace / Overview','Çalışma alanı / Genel bakış')) ?></span><div class="actions">
<a href="<?= esc(site_url('starter/language/en'),'attr') ?>" hreflang="en">EN</a><a href="<?= esc(site_url('starter/language/tr'),'attr') ?>" hreflang="tr">TR</a>
<button id="theme-toggle" type="button" aria-label="<?= esc($t('Toggle color theme','Temayı değiştir'),'attr') ?>">◐</button>
<a href="<?= esc(site_url('logout'),'attr') ?>"><?= esc($t('Sign out','Çıkış')) ?></a></div></header>
<main><div class="intro"><div><span class="eyebrow"><?= esc($t('CONTROL CENTER','KONTROL MERKEZİ')) ?></span><h1><?= esc($t('Welcome','Hoş geldin')) ?>, <?= esc($username) ?></h1><p><?= esc($t('Manage your application from one workspace.','Uygulamanı tek bir çalışma alanından yönet.')) ?></p></div><span class="status"><?= esc($t('Session active','Oturum aktif')) ?></span></div>
<div class="cards">
<section class="card"><span class="icon-tile">01</span><small><?= esc($t('AUTHENTICATION','KİMLİK DOĞRULAMA')) ?></small><h2><?= esc($t('Protected','Korumalı')) ?></h2><p>CodeIgniter Shield</p></section>
<section class="card"><span class="icon-tile">02</span><small><?= esc($t('ACCESS CONTROL','ERİŞİM KONTROLÜ')) ?></small><h2><?= esc(auth()->user()->inGroup('admin') ? $t('Administrator','Yönetici') : $t('Member','Üye')) ?></h2><p><?= esc($t('Group-based authorization','Grup bazlı yetkilendirme')) ?></p></section>
<section class="card"><span class="icon-tile">03</span><small><?= esc($t('APPLICATION','UYGULAMA')) ?></small><h2><?= esc($t('Health endpoint','Sağlık kontrolü')) ?></h2><a href="<?= esc(site_url('api/health'),'attr') ?>"><?= esc($t('View JSON response','JSON yanıtını gör')) ?> →</a></section>
</div>
<section class="card panel"><h2><?= esc($t('Quick actions','Hızlı işlemler')) ?></h2><div class="quick">
<?php if (auth()->user()->inGroup('admin')): ?><a href="<?= esc(site_url('admin/users'),'attr') ?>"><?= esc($t('Browse users','Kullanıcıları görüntüle')) ?> →</a><?php endif ?>
<a href="<?= esc(site_url('api/health'),'attr') ?>"><?= esc($t('Inspect application health','Uygulama durumunu kontrol et')) ?> →</a>
</div></section>
<footer>CodeIgniter 4 Starter Kit · <?= esc($t('Development preview','Geliştirme önizlemesi')) ?></footer></main></div></div></body></html>