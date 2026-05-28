<div class="container">
    <div class="page-section-header">
        <h2>Cadastro de usuario</h2>
        <a class="button-secondary" href="?p=user/index">Voltar</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <p><?php echo htmlspecialchars($error) ?></p>
        </div>
    <?php endif; ?>

    <form method="post" action="?p=user/create">
        <?php echo $this->csrfField(); ?>

        <div class="form-group">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" required placeholder="Nome do usuario" value="<?php echo htmlspecialchars($name ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required placeholder="usuario@empresa.com.br" value="<?php echo htmlspecialchars($email ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required minlength="6" placeholder="Senha inicial">
            <p class="form-help">Use pelo menos 6 caracteres.</p>
        </div>

        <div class="form-group">
            <label for="role">Perfil</label>
            <select id="role" name="role" required>
                <option value="user" <?php echo ($role ?? 'user') === 'user' ? 'selected' : '' ?>>Usuario</option>
                <option value="admin" <?php echo ($role ?? '') === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </div>

        <button type="submit">Cadastrar usuario</button>
    </form>
</div>
