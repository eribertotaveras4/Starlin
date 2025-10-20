<?php
$user = current_user();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset_url('css/theme.css') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="<?= base_url() ?>">
        <img src="<?= asset_url('img/logo.svg') ?>" alt="logo" height="32" class="me-2">
        <span class="fw-semibold">Meli’Postres RD</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <?php if ($user): ?>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=dashboard/index">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=categories/index">Categorías</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=products/index">Productos</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=sales/index">Ventas</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=purchases/index">Compras</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=customers/index">Clientes</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=suppliers/index">Proveedores</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=expenses/index">Gastos</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=reports/index">Reportes</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>?route=settings/index">Configuración</a></li>
        </ul>
        <div class="d-flex align-items-center gap-3">
          <span class="text-muted small">Hola, <?= htmlspecialchars($user['name'] ?? $user['username']) ?></span>
          <a href="<?= base_url() ?>?route=auth/logout" class="btn btn-outline-danger btn-sm">Salir</a>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </nav>
  <main class="container py-3">
    <?php if (!empty($flashes)): ?>
      <?php foreach ($flashes as $type => $messages): ?>
        <?php foreach ($messages as $msg): ?>
          <div class="alert alert-<?= htmlspecialchars($type) ?>"><?= htmlspecialchars($msg) ?></div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    <?php endif; ?>
