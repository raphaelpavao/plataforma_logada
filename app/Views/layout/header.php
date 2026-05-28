<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(appName()) ?></title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars(assetUrl('public/css/style.css')) ?>">
</head>
<body>
<?php
$currentPage = $_GET['p'] ?? 'dashboard/index';
$isAuthPage = strpos($currentPage, 'auth/') === 0;
$isAppPage = !empty($_SESSION['user_id']) && !$isAuthPage;
$pageTitle = 'Dashboard';

if (strpos($currentPage, 'user/changePassword') === 0) {
    $pageTitle = 'Minha senha';
} elseif (strpos($currentPage, 'user/') === 0) {
    $pageTitle = 'Usuarios';
}
?>

<?php if ($isAppPage): ?>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-mark"><?php echo htmlspecialchars(strtoupper(substr(appName(), 0, 1))) ?></span>
            <div class="brand-copy">
                <strong><?php echo htmlspecialchars(appName()) ?></strong>
                <span>Plataforma logada</span>
            </div>
        </div>

        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-expanded="true" aria-label="Alternar menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="sidebar-nav" aria-label="Menu principal">
            <a href="?p=dashboard/index" class="sidebar-link <?php echo strpos($currentPage, 'dashboard/') === 0 ? 'active' : '' ?>">
                <span class="sidebar-icon">D</span>
                <span class="sidebar-label">Dashboard</span>
            </a>
            <?php if (($_SESSION['user_role'] ?? null) === 'admin'): ?>
                <a href="?p=user/index" class="sidebar-link <?php echo strpos($currentPage, 'user/') === 0 && strpos($currentPage, 'user/changePassword') !== 0 ? 'active' : '' ?>">
                    <span class="sidebar-icon">U</span>
                    <span class="sidebar-label">Usuarios</span>
                </a>
            <?php endif; ?>
        </nav>
    </aside>

    <div class="content-area">
        <header class="topbar">
            <div>
                <p class="topbar-kicker"><?php echo htmlspecialchars(appName()) ?></p>
                <h1><?php echo htmlspecialchars($pageTitle) ?></h1>
            </div>

            <div class="account-menu" id="accountMenu">
                <button type="button" class="account-button" id="accountMenuButton" aria-expanded="false" aria-haspopup="true">
                    <span class="user-icon"><?php echo strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></span>
                    <span class="account-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?></span>
                    <span class="account-caret"></span>
                </button>

                <div class="account-dropdown" id="accountMenuDropdown" role="menu">
                    <div class="account-dropdown-header">
                        <span>Logado como</span>
                        <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?></strong>
                    </div>
                    <a href="?p=user/changePassword" class="dropdown-link" role="menuitem">Mudar minha senha</a>
                    <form method="post" action="?p=auth/logout" class="logout-form">
                        <?php echo $this->csrfField(); ?>
                        <button type="submit" class="logout-button" role="menuitem">Sair</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="page-main">
<?php else: ?>
<main class="auth-main">
<?php endif; ?>
