<?php
namespace App\Services;

use App\Repositories\UserRepositoryPDO;

class AuthService {
    private $userRepository;

    public function __construct() {
        $this->userRepository = new UserRepositoryPDO();
    }

    public function signIn($email, $password) {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return false;
        }

        $passwordHash = $this->userRepository->getPasswordHash($email);
        if ($passwordHash && password_verify($password, $passwordHash)) {
            $_SESSION['user'] = $user->toArray();
            $_SESSION['login_time'] = time();
            $_SESSION['visits'] = 0;
            return true;
        }

        return false;
    }

    public function signUp($name, $email, $password) {
        $existingUser = $this->userRepository->findByEmail($email);

        if ($existingUser) {
            return false;
        }

        $nameParts = explode(' ', trim($name), 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? $firstName;

        $user = $this->userRepository->create($firstName, $lastName, $email, $password, 'attendee');

        if ($user) {
            $_SESSION['user'] = $user->toArray();
            $_SESSION['login_time'] = time();
            $_SESSION['visits'] = 0;
            return true;
        }

        return false;
    }

    public function signOut() {
        Session::destroy('/hub');
    }

    public function getCurrentUser() {
        if (!isset($_SESSION['user'])) {
            return null;
        }

        return $this->userRepository->findById($_SESSION['user']['id']);
    }

    public function isLoggedIn() {
        return isset($_SESSION['user']);
    }
}
