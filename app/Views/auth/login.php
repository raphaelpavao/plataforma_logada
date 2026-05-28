<div class="container auth-box">
    <div class="auth-brand">
        <div class="auth-logo"><?php echo htmlspecialchars(strtoupper(substr(appName(), 0, 1))) ?></div>
        <div>
            <h2><?php echo htmlspecialchars(appName()) ?></h2>
        </div>
    </div>

    <h3>Entrar na conta</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <p><?php echo htmlspecialchars($error) ?></p>
        </div>
    <?php endif; ?>

    <form method="post" action="?p=auth/login">
        <?php echo $this->csrfField(); ?>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email ?? '') ?>" placeholder="seu.email@exemplo.com">
        </div>

        <div class="form-group">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required placeholder="Sua senha">
        </div>

        <button type="submit">Entrar</button>
    </form>
</div>
