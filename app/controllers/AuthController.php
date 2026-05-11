<?php
class AuthController extends Controller {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login(): void {
        if (Auth::check()) { $this->redirect('dashboard'); }

        if ($this->isPost()) {
            Helper::verifyCsrf();
            $email    = $this->post('email');
            $password = $this->post('password');
            $user     = $this->userModel->findOne(['email' => $email, 'is_active' => 1]);

            if ($user && password_verify($password, $user['password'])) {
                Auth::login($user);
                $this->userModel->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
                Helper::logActivity('login');
                $this->redirect('dashboard');
            }
            Session::setFlash('error', 'Email atau password salah.');
        }
        $this->view('auth.login', ['title' => 'Login - ' . APP_NAME]);
    }

    public function logout(): void {
        Helper::logActivity('logout');
        Auth::logout();
        $this->redirect('auth/login');
    }

    public function forgotPassword(): void {
        $this->view('auth.forgot_password', ['title' => 'Lupa Password - ' . APP_NAME]);
    }
}
