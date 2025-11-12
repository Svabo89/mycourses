<?php
namespace App\Repositories;

use App\Models\User;

class UserRepository {
    private static $users = [];
    private static $nextId = 1;

    public function __construct() {
        if (empty(self::$users)) {
            self::$users = [
                1 => new User(1, 'Taylor Attendee', 'taylor@rit.edu', 'attendee'),
                2 => new User(2, 'Admin User', 'admin@rit.edu', 'admin'),
                3 => new User(3, 'Jordan Student', 'jordan@rit.edu', 'attendee'),
            ];
            self::$nextId = 4;
        }
    }

    public function findById($id) {
        return self::$users[$id] ?? null;
    }

    public function findByEmail($email) {
        foreach (self::$users as $user) {
            if ($user->getEmail() === $email) {
                return $user;
            }
        }
        return null;
    }

    public function getAll() {
        return array_values(self::$users);
    }

    public function create($name, $email, $role) {
        $id = self::$nextId++;
        $user = new User($id, $name, $email, $role);
        self::$users[$id] = $user;
        return $user;
    }
}
