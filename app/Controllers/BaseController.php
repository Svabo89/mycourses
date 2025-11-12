<?php
namespace App\Controllers;

use App\Services\AuthService;
use App\Services\Session;

class BaseController {
    protected $authService;

    public function __construct() {
        Session::start();
        if (Session::isExpired()) {
            Session::destroy('/signin');
        }
        $this->authService = new AuthService();
    }

    protected function getCurrentUser() {
        return $this->authService->getCurrentUser();
    }

    protected function isLoggedIn() {
        return $this->authService->isLoggedIn();
    }

    protected function requireAuth() {
        if (!$this->isLoggedIn()) {
            redirect('/signin');
        }
    }

    protected function requireAdmin() {
        if (!$this->isLoggedIn()) {
            redirect('/signin');
        }

        $user = $this->getCurrentUser();
        if (!$user || !$user->isAdmin()) {
            redirect('/hub');
        }
    }
}
