<div class="dashboard-page">
    <section class="container">
        <div class="page-section-header">
            <div>
                <h2>Visao geral</h2>
                <p>Base inicial para uma plataforma logada com usuarios, empresas e permissoes.</p>
            </div>
        </div>

        <div class="metrics-grid">
            <article class="metric-card">
                <span class="metric-label">Usuarios</span>
                <strong><?php echo htmlspecialchars((string) ($totalUsers ?? 0)) ?></strong>
            </article>

            <article class="metric-card">
                <span class="metric-label">Perfil</span>
                <strong><?php echo htmlspecialchars(($currentRole ?? 'user') === 'admin' ? 'Admin' : 'Usuario') ?></strong>
            </article>
        </div>
    </section>

    <section class="container">
        <div class="page-section-header">
            <h2>Proximos modulos</h2>
        </div>

        <p>Use esta tela como ponto de partida para adicionar os indicadores e fluxos principais do novo produto.</p>
    </section>
</div>
