<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contagem 360</title>

    <link rel="icon" href="img/logo.png" type="image/png">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

</head>

<?php
// Itens do menu das páginas internas
$itensMenu = [
    "landing" => "Início",
    "home" => "Painel",
    "eventos" => "Eventos",
    "noticias" => "Notícias",
];
?>

<body class="d-flex flex-column min-vh-100">

    <header>

        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

            <div class="container">

                <!-- Logo -->
                <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                    <img src="img/logo.png" alt="Logo Contagem 360" width="150" class="me-2">
                    <div>
                        <h4 class="m-0">Contagem <span id="xbox">360</span></h4>
                        <small class="text-muted">Turismo • Cultura • Eventos</small>
                    </div>
                </a>

                <!-- Botão Mobile -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menu -->
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto">
                        <?php foreach ($itensMenu as $rota => $titulo): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $page === $rota ? "active" : "" ?>"
                                    href="index.php?page=<?= $rota ?>"><?= $titulo ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            </div>

        </nav>

    </header>

    <main class="flex-grow-1 pb-5">
