<?php
if (!isset($titulo) || $titulo === '') {
    $titulo = 'Sistema Web';
}

$paginaAtual = basename($_SERVER['PHP_SELF'] ?? '');
$isDashboard = $paginaAtual === 'index.php';
$isCadastro = $paginaAtual === 'cadastro.php';
?>
<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></title>
    <link href="/includes/css/bootstrap/bootstrap.min.css" rel="stylesheet" />
    <link href="/includes/css/bootstrap/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="/includes/css/app.css" rel="stylesheet" />
</head>

<body>
    <nav class="bg-primary navbar site-navbar navbar-expand px-2">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-2">
                <button
                    class="btn btn-primary-light btn-lg d-lg-none"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu"
                    aria-label="Abrir menu">
                    <i class="bi bi-list"></i>
                </button>
                <a class="navbar-brand mb-0 h1 fs-6 fw-semibold text-dark" href="/index.php">Sistema Web</a>
            </div>
        </div>
    </nav>

    <div class="app-layout">
        <aside
            class="sidebar offcanvas-lg offcanvas-start border-0"
            tabindex="-1"
            id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel">
            <div class="offcanvas-header d-lg-none">
                <h2 class="offcanvas-title h6 m-0 text-dark" id="sidebarMenuLabel">SISTEMA WEB</h2>
                <button
                    type="button"
                    class="btn-close btn-sm"
                    data-bs-dismiss="offcanvas"
                    data-bs-target="#sidebarMenu"
                    aria-label="Fechar"></button>
            </div>

            <div class="offcanvas-body d-block">
                <div class="small text-uppercase text-secondary ps-2 mb-1">Menu</div>
                <nav class="nav flex-column mb-3">
                    <a class="nav-link js-nav-link <?php echo $isDashboard ? 'active' : ''; ?>" href="/index.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                    <a class="nav-link js-nav-link <?php echo $isCadastro ? 'active' : ''; ?>" href="/cadastro.php"><i class="bi bi-folder2-open me-2"></i>Cadastros</a>
                    <a class="nav-link js-nav-link" href="#"><i class="bi bi-bar-chart-line me-2"></i>Relatorios</a>
                    <a class="nav-link js-nav-link" href="#"><i class="bi bi-cash-coin me-2"></i>Financeiro</a>
                </nav>

                <div class="small text-uppercase text-secondary ps-2 mb-1">Admin</div>
                <nav class="nav flex-column">
                    <a class="nav-link js-nav-link" href="#"><i class="bi bi-people me-2"></i>Usuarios</a>
                    <a class="nav-link js-nav-link" href="#"><i class="bi bi-shield-lock me-2"></i>Permissoes</a>
                    <a class="nav-link js-nav-link" href="#"><i class="bi bi-gear me-2"></i>Configuracoes</a>
                </nav>
            </div>
        </aside>

        <main class="content">
