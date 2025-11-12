<?php
namespace App\Controllers;

use App\Views\View;

class AuthController extends BaseController {
    public function signinForm() {
        if ($this->isLoggedIn()) {
            redirect('/hub');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($this->authService->signIn($email, $password)) {
                redirect('/hub');
            } else {
                $error = 'Invalid credentials. Try password123 for any user.';
            }
        }

        View::render('pages/signin', [
            'title' => 'Sign In - EventSync',
            'error' => $error
        ]);
    }

    public function signupForm() {
        if ($this->isLoggedIn()) {
            redirect('/hub');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($this->authService->signUp($name, $email, $password)) {
                redirect('/hub');
            } else {
                $error = 'Email already exists.';
            }
        }

        View::render('pages/signup', [
            'title' => 'Sign Up - EventSync',
            'error' => $error
        ]);
    }

    public function signout() {
        $this->authService->signOut();
        redirect('/hub');
    }
}
