<?php
class UserController extends Controller
{
    public function index()
    {
        $this->requireAdmin();

        $userModel = new User();

        $this->render('user/index', [
            'users' => $userModel->all(),
            'currentUserId' => (int) ($_SESSION['user_id'] ?? 0),
        ]);
    }

    public function create()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = (string) ($_POST['password'] ?? '');
            $role = (string) ($_POST['role'] ?? 'user');
            $error = $this->validateUserData($name, $email, $password, $role);

            try {
                $userModel = new User();
                if ($error === null && $userModel->emailExists($email)) {
                    $error = 'Ja existe um usuario com este e-mail';
                }

                if ($error !== null) {
                    throw new InvalidArgumentException($error);
                }

                $userModel->create($name, $email, $password, $role);
                $this->redirect('user/index');
            } catch (InvalidArgumentException $e) {
                $this->render('user/create', [
                    'error' => $e->getMessage(),
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                ]);
            } catch (Exception $e) {
                $this->render('user/create', [
                    'error' => 'Nao foi possivel criar o usuario',
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                ]);
            }
            return;
        }

        $this->render('user/create', [
            'role' => 'user',
        ]);
    }

    public function changePassword()
    {
        $this->requireAuth();
        $userModel = new User();
        $user = $userModel->findById((int) $_SESSION['user_id']);

        if (!$user) {
            http_response_code(404);
            echo 'Usuario nao encontrado';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $currentPassword = (string) ($_POST['current_password'] ?? '');
            $password = (string) ($_POST['password'] ?? '');
            $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');
            $error = $this->validatePasswordChange($password, $passwordConfirmation);

            if ($error === null && !password_verify($currentPassword, $user['password'])) {
                $error = 'Senha atual incorreta';
            }

            if ($error !== null) {
                $this->render('user/change_password', [
                    'error' => $error,
                ]);
                return;
            }

            $userModel->updatePassword((int) $user['id'], $password);
            $this->render('user/change_password', [
                'success' => 'Senha alterada com sucesso',
            ]);
            return;
        }

        $this->render('user/change_password');
    }

    public function resetPassword()
    {
        $this->requireAdmin();

        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $userModel = new User();
        $user = $id > 0 ? $userModel->findById($id) : null;

        if (!$user) {
            http_response_code(404);
            echo 'Usuario nao encontrado';
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $password = (string) ($_POST['password'] ?? '');
            $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');
            $error = $this->validatePasswordChange($password, $passwordConfirmation);

            if ($error !== null) {
                $this->render('user/reset_password', [
                    'error' => $error,
                    'user' => $user,
                ]);
                return;
            }

            $userModel->updatePassword((int) $user['id'], $password);
            $this->render('user/reset_password', [
                'success' => 'Senha redefinida com sucesso',
                'user' => $user,
            ]);
            return;
        }

        $this->render('user/reset_password', [
            'user' => $user,
        ]);
    }

    public function delete()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('user/index');
        }

        $this->validateCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $userModel = new User();
        $user = $id > 0 ? $userModel->findById($id) : null;

        if (!$user || $id === (int) ($_SESSION['user_id'] ?? 0)) {
            http_response_code(403);
            echo 'Acesso negado';
            exit;
        }

        $userModel->softDelete($id);
        $this->redirect('user/index');
    }

    private function requireAdmin(): void
    {
        $this->requireAuth();

        if ($this->currentUserRole() !== 'admin') {
            http_response_code(403);
            echo 'Acesso negado';
            exit;
        }
    }

    private function validateUserData(string $name, string $email, string $password, string $role): ?string
    {
        if ($name === '') {
            return 'Informe o nome do usuario';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Informe um e-mail valido';
        }

        $passwordError = $this->validatePassword($password);
        if ($passwordError !== null) {
            return $passwordError;
        }

        if (!in_array($role, ['admin', 'user'], true)) {
            return 'Perfil de usuario invalido';
        }

        return null;
    }

    private function validatePasswordChange(string $password, string $passwordConfirmation): ?string
    {
        $passwordError = $this->validatePassword($password);
        if ($passwordError !== null) {
            return $passwordError;
        }

        if ($password !== $passwordConfirmation) {
            return 'A confirmacao da senha nao confere';
        }

        return null;
    }

    private function validatePassword(string $password): ?string
    {
        if (strlen($password) < 6) {
            return 'A senha deve ter pelo menos 6 caracteres';
        }

        return null;
    }
}
