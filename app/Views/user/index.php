<div class="container">
    <div class="page-section-header">
        <h2>Usuarios cadastrados</h2>
        <a class="button" href="?p=user/create">Cadastrar novo usuario</a>
    </div>

    <?php if (empty($users)): ?>
        <p>Nenhum usuario cadastrado ainda.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Perfil</th>
                    <th class="actions-column">Acoes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['name']) ?></td>
                        <td><?php echo htmlspecialchars($user['email']) ?></td>
                        <td><?php echo htmlspecialchars($user['role'] === 'admin' ? 'Administrador' : 'Usuario') ?></td>
                        <td class="actions-cell">
                            <a class="button-secondary" href="?p=user/resetPassword&id=<?php echo htmlspecialchars($user['id']) ?>">Resetar senha</a>

                            <?php if ((int) $user['id'] !== (int) ($currentUserId ?? 0)): ?>
                                <form method="post" action="?p=user/delete" class="inline-form" onsubmit="return confirm('Tem certeza que deseja excluir este usuario?');">
                                    <?php echo $this->csrfField(); ?>
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']) ?>">
                                    <button type="submit" class="button-danger">Excluir</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
