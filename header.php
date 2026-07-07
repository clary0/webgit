<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      :root{
        --brand: #0b5ed7; /* azul marino */
        --brand-dark: #083e9e;
        --accent: #f59e0b; /* dorado */
        --bg-gradient: linear-gradient(180deg,#f4f7ff,#ffffff);
        --muted: #6c757d;
      }
      body {padding-top: 70px; background: var(--bg-gradient);}
      .brand {font-weight:700; letter-spacing:0.3px; color:var(--brand-dark)}
      .navbar, .bg-primary {background: linear-gradient(90deg,var(--brand-dark),var(--brand)) !important}
      .btn-primary {background: var(--brand); border: none}
      .btn-primary:hover {background: var(--brand-dark)}
      .text-primary {color: var(--brand-dark) !important}
      .card {border-radius: .75rem}
      .small-muted {color: var(--muted)}
    </style>
  </head>
  <body class="d-flex flex-column min-vh-100">

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand" href="inicio.php">Mi App</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if(!empty($_SESSION['usuario'])): ?>
            <li class="nav-item"><a class="nav-link" href="usuarios.php">Usuarios</a></li>
            <li class="nav-item"><span class="nav-link disabled">Hola, <?= htmlspecialchars($_SESSION['usuario']) ?></span></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar sesión</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
