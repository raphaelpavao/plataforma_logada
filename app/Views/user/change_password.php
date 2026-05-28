<div class="container">
    <div class="page-section-header">
        <h2>Minha senha</h2>
        <a class="button-secondary" href="?p=dashboard/index">Voltar</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <p><?php echo htmlspecialchars($error) ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <p><?php echo htmlspecialchars($success) ?></p>
        </div>
    <?php endif; ?>

    <form method="post" action="?p=user/changePassword">
        <?php echo $this->csrfField(); ?>

        <div class="form-group">
            <label for="current_password">Senha atual</label>
            <input type="password" id="current_password" name="current_password" required placeholder="Sua senha atual">
        </div>

        <div class="form-group">
            <label for="password">Nova senha</label>
            <input type="password" id="password" name="password" required minlength="6" placeholder="Nova senha">
            <p class="form-help">Use pelo menos 6 caracteres.</p>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmar nova senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" placeholder="Repita a nova senha">
        </div>

        <button type="submit">Alterar senha</button>
    </form>
</div>
