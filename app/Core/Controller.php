<?php
abstract class Controller
{
    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
    }

    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    protected function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($this->csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
    }

    protected function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token) || !hash_equals($this->csrfToken(), $token)) {
            http_response_code(419);
            echo 'Sessao expirada. Recarregue a pagina e tente novamente.';
            exit;
        }
    }

    protected function render(string $view, array $data = [])
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../Views/layout/header.php';
        require __DIR__ . '/../Views/' . $view . '.php';
        require __DIR__ . '/../Views/layout/footer.php';
    }

    protected function currentUserRole(): ?string
    {
        if (!empty($_SESSION['user_role'])) {
            return $_SESSION['user_role'];
        }

        if (!empty($_SESSION['user_id'])) {
            $userModel = new User();
            $user = $userModel->findById((int) $_SESSION['user_id']);
            if ($user && isset($user['role'])) {
                $_SESSION['user_role'] = $user['role'];
                return $_SESSION['user_role'];
            }
        }

        return null;
    }

    protected function redirect(string $path)
    {
        header('Location: ?p=' . $path);
        exit;
    }
}
