<?php
namespace App\Models;

/**
 * User Model
 * Handles user authentication with hard-coded credentials (no database)
 */
class UserModel extends Model {

    private $hardCodedUsers = [
        'admin' => [
            'password' => 'Admin123!',
            'role' => 'admin'
        ],
        'user' => [
            'password' => 'User123!',
            'role' => 'user'
        ]
    ];

    /**
     * Get CSRF token for forms
     * @return string CSRF token
     */
    public function getCsrfToken(): string {
        return $this->csrfToken();
    }

    /**
     * Get validation errors
     * @return array Errors
     */
    public function getErrors(): array {
        return $this->errors();
    }

    /**
     * Process and validate login data
     * @param array $post POST data
     * @return array|false User data on success, false on failure
     */
    public function getLoginViewModel(array $post): array|false {
        $csrfToken = $post['csrf'] ?? '';

        if (!$this->verifyCsrf($csrfToken)) {
            $this->errors = ['csrf' => 'Invalid CSRF token'];
            return false;
        }

        $username = $this->sanitize($post['username'] ?? '');
        $password = $post['password'] ?? '';

        $rules = [
            'username' => [
                'required' => true,
                'min' => 3,
                'max' => 50,
                'regex' => '/^[A-Za-z0-9_]+$/'
            ],
            'password' => [
                'required' => true,
                'min' => 6
            ]
        ];

        $errors = $this->validate([
            'username' => $username,
            'password' => $password
        ], $rules);

        if (!empty($errors)) {
            return false;
        }

        if (!isset($this->hardCodedUsers[$username])) {
            $this->errors = ['login' => 'Invalid username or password'];
            return false;
        }

        $user = $this->hardCodedUsers[$username];

        if ($user['password'] !== $password) {
            $this->errors = ['login' => 'Invalid username or password'];
            return false;
        }

        return [
            'username' => $username,
            'role' => $user['role']
        ];
    }
}
