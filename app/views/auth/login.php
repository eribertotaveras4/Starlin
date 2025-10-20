<?php
// Standalone login view without navbar items
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ingreso - <?= htmlspecialchars(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset_url('css/theme.css') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-sm p-4" style="max-width: 420px; width: 100%;">
      <div class="text-center mb-3">
        <img src="<?= asset_url('img/logo.svg') ?>" alt="logo" height="64" class="mb-2">
        <h1 class="h5 fw-semibold m-0">Meli’Postres RD</h1>
        <p class="text-muted small">Acceda a su cuenta</p>
      </div>
      <?php $flashes = get_flashes(); if (!empty($flashes)): ?>
        <?php foreach ($flashes as $type => $messages): ?>
          <?php foreach ($messages as $msg): ?>
            <div class="alert alert-<?= htmlspecialchars($type) ?>"><?= htmlspecialchars($msg) ?></div>
          <?php endforeach; ?>
        <?php endforeach; ?>
      <?php endif; ?>
      <form method="post" action="<?= base_url() ?>?route=auth/login">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <div class="mb-3">
          <label class="form-label">Usuario</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
      </form>
      <div class="text-center mt-3">
        <small class="text-muted">© <?= date('Y') ?> Meli’Postres RD</small>
      </div>
    </div>
  </div>
</body>
</html>
