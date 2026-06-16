<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Proyectos</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= base_url() ?>">Gestión de Proyectos</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('proyecto') ?>">Proyectos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('cliente') ?>">Clientes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('tarea') ?>">Tareas</a>
        </li>
      </ul>
      <button id="theme-toggle" class="btn btn-sm">Alternar Tema</button>
    </div>
  </div>
</nav>

<div class="container">
