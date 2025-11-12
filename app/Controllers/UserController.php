<?php
namespace App\Controllers;

/**
 * User Controller
 * Handles authentication: login, logout, and welcome page
 */
class UserController extends Controller {

    /**
     * Show login form (GET)
     */
    public function login(): void {
        $model = $this->model('User');
        $csrfToken = $model->getCsrfToken();

        $this->view([
            'csrf' => $csrfToken,
            'errors' => []
        ]);
    }

    /**
     * Process login form (POST)
     */
    public function doLogin(): void {
        $this->requirePost();

        $model = $this->model('User');
        $result = $model->getLoginViewModel($_POST);

        if ($result === false) {
            $this->view([
                'csrf' => $model->getCsrfToken(),
                'errors' => $model->getErrors()
            ], 'user/login.php');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['username'] = $result['username'];
        $_SESSION['role'] = $result['role'];

        $this->redirect('?controller=user&action=welcome');
    }

    /**
     * Logout and destroy session
     */
    public function logout(): void {
        session_destroy();
        $this->redirect('?controller=user&action=login');
    }

    /**
     * Welcome page (role-specific content)
     */
    public function welcome(): void {
        $this->guardAuth();

        $this->view([
            'username' => $_SESSION['username'],
            'role' => $_SESSION['role']
        ]);
    }
}
