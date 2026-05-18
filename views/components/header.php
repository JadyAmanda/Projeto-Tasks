<?php
// ============================================================
// views/components/header.php
// Cabeçalho reutilizável — incluído em todas as páginas com:
// require_once 'views/components/header.php';
// ============================================================

// $counts deve ser passado pela página que inclui este arquivo
$counts = $counts ?? ['total' => 0, 'pending' => 0, 'done' => 0];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <!-- Viewport: essencial para responsividade em mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Tarefas ✨</title>

    <!--
        Bootstrap 5.3 via CDN (Content Delivery Network)
        CDN = arquivo hospedado externamente, carregado mais rápido
        por cache do navegador. Não precisa instalar nada.
    -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous"
    >

    <!--
        Bootstrap Icons — biblioteca de ícones SVG do Bootstrap.
        Usada com classes como: <i class="bi bi-check-circle"></i>
    -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <!--
        Google Fonts — importa fontes tipográficas da web.
        'Nunito' para corpo (legível e arredondada).
        'Pacifico' para o título principal (personalidade).
    -->
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&family=Pacifico&display=swap"
        rel="stylesheet"
    >

    <!-- CSS personalizado do projeto -->
    <link rel="stylesheet" href="/Projeto_Tasks/assets/css/style.css">
</head>
<body>

<!-- ── Header ────────────────────────────────────────────── -->
<header class="app-header">
    <div class="container">
        <div class="header-inner">

            <!-- Logo/Título -->
            <div class="brand">
                <span class="brand-emoji">🌸</span>
                <h1 class="brand-title">Minhas Tarefas</h1>
            </div>

            <!-- Contadores de Status -->
            <div class="counters">
                <div class="counter counter-total">
                    <span class="counter-value" id="count-total"><?= $counts['total'] ?></span>
                    <span class="counter-label">Total</span>
                </div>
                <div class="counter counter-pending">
                    <span class="counter-value" id="count-pending"><?= $counts['pending'] ?></span>
                    <span class="counter-label">Pendentes</span>
                </div>
                <div class="counter counter-done">
                    <span class="counter-value" id="count-done"><?= $counts['done'] ?></span>
                    <span class="counter-label">Concluídas</span>
                </div>
            </div>

        </div>
    </div>
</header>
