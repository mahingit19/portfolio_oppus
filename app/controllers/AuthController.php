<?php

class AuthController extends Controller
{

    public function login()
    {
        if (Session::isLoggedIn()) {
            $this->redirect('admin/dashboard');
        }

        if ($this->isPost()) {
            $email = $this->sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                Session::setFlash('error', 'Email and password are required.');
                $this->redirect('admin/login');
            }

            $userModel = new User();
            $user = $userModel->authenticate($email, $password);

            if ($user) {
                Session::set('user_id', $user->id);
                Session::set('user_name', $user->name);
                Session::set('user_email', $user->email);
                Session::set('user_avatar', $user->avatar);
                Session::setFlash('success', 'Welcome back, ' . $user->name . '!');
                $this->redirect('admin/dashboard');
            }
            else {
                Session::setFlash('error', 'Invalid email or password.');
                $this->redirect('admin/login');
            }
        }

        $data = [
            'pageTitle' => 'Admin Login',
            'settings' => $this->getAllSettings()
        ];

        $this->render('auth/login', $data, 'auth');
    }

    public function logout()
    {
        Session::destroy();
        session_start();
        Session::setFlash('success', 'You have been logged out successfully.');
        $this->redirect('admin/login');
    }
}
