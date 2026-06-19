<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../config/config.php';
?>
<header class="site-header">
  <div class="wrap">
    <div class="logo">🏋️ Cadena Gym</div>
    <nav class="menu">
      <a href="<?= BASE_URL ?>/index.php">🏠 Inicio</a>
      <a href="<?= BASE_URL ?>/views/auth/register.php">➕ Registro socio</a>
      <a href="<?= BASE_URL ?>/views/auth/login.php">🔐 Login socio</a>
      <a href="<?= BASE_URL ?>/views/admin/register.php">👑 Registro admin</a>
      <a href="<?= BASE_URL ?>/views/admin/login.php">🛡️ Login admin</a>

      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="<?= BASE_URL ?>/views/user/area.php">🙋 Mi zona</a>
        <a href="<?= BASE_URL ?>/views/auth/logout.php">🚪 Salir</a>
      <?php endif; ?>

      <?php if (!empty($_SESSION['admin_id'])): ?>
        <a href="<?= BASE_URL ?>/views/admin/panel.php">⚙️ Panel</a>
        <a href="<?= BASE_URL ?>/views/admin/logout.php">🚪 Salir admin</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
