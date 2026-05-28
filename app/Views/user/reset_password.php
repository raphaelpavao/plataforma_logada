<div class="container">
    <div class="page-section-header">
        <div>
            <h2>Resetar senha</h2>
            <p><?php echo htmlspecialchars($user['name'] ?? '') ?> - <?php echo htmlspecialchars($user['email'] ?? '') ?></p>
        </div>
        <a class="button-secondary" href="?p=user/index">Voltar</a>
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

    <form method="post" action="?p=user/resetPassword">
        <?php echo $this->csrfField(); ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id'] ?? '') ?>">

        <div class="form-group">
            <label for="password">Nova senha</label>
            <input type="password" id="password" name="password" required minlength="6" placeholder="Nova senha">
            <p class="form-help">Use pelo menos 6 caracteres.</p>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmar nova senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" placeholder="Repita a nova senha">
        </div>

        <button type="submit">Salvar nova senha</button>
    </form>
</div>
