<?php
class AuthController extends Controller
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'] ?? $user['email'];
                $_SESSION['user_role'] = $user['role'] ?? 'user';
                $this->redirect('dashboard/index');
            }

            $this->render('auth/login', [
                'error' => 'Credenciais invalidas',
                'email' => $email,
            ]);
            return;
        }

        $this->render('auth/login');
    }

    public function logout()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('dashboard/index');
        }

        $this->validateCsrf();
        $_SESSION = [];
        session_destroy();
        $this->redirect('auth/login');
    }
}
