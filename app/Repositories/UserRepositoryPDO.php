<?php
namespace App\Repositories;

use App\Models\Model;
use App\Models\User;

class UserRepositoryPDO extends Model {
    public function findById(int $id): ?User {
        $sql = "SELECT a.attendee_id, a.first_name, a.last_name, a.email, r.name as role
                FROM attendee a
                JOIN role r ON a.role_id = r.role_id
                WHERE a.attendee_id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return new User($row['attendee_id'], $row['first_name'] . ' ' . $row['last_name'], $row['email'], $row['role']);
    }

    public function findByEmail(string $email): ?User {
        $sql = "SELECT a.attendee_id, a.first_name, a.last_name, a.email, r.name as role
                FROM attendee a
                JOIN role r ON a.role_id = r.role_id
                WHERE a.email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();

        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return new User($row['attendee_id'], $row['first_name'] . ' ' . $row['last_name'], $row['email'], $row['role']);
    }

    public function getPasswordHash(string $email): ?string {
        $sql = "SELECT password FROM attendee WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email, \PDO::PARAM_STR);
        $stmt->execute();

        $row = $stmt->fetch();
        return $row ? $row['password'] : null;
    }

    public function create(string $firstName, string $lastName, string $email, string $password, string $role = 'attendee'): ?User {
        $roleId = $this->getRoleId($role);
        if (!$roleId) {
            return null;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO attendee (first_name, last_name, email, password, role_id)
                VALUES (:first_name, :last_name, :email, :password, :role_id)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':first_name', $firstName, \PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastName, \PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, \PDO::PARAM_STR);
        $stmt->bindParam(':password', $hashedPassword, \PDO::PARAM_STR);
        $stmt->bindParam(':role_id', $roleId, \PDO::PARAM_INT);

        if ($stmt->execute()) {
            $id = $this->db->lastInsertId();
            return new User($id, $firstName . ' ' . $lastName, $email, $role);
        }

        return null;
    }

    public function getAll(): array {
        $sql = "SELECT a.attendee_id, a.first_name, a.last_name, a.email, r.name as role
                FROM attendee a
                JOIN role r ON a.role_id = r.role_id
                ORDER BY a.attendee_id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $users = [];
        while ($row = $stmt->fetch()) {
            $users[] = new User($row['attendee_id'], $row['first_name'] . ' ' . $row['last_name'], $row['email'], $row['role']);
        }

        return $users;
    }

    public function getAllRaw(): array {
        $sql = "SELECT a.attendee_id, a.first_name, a.last_name, a.email, r.name as role, r.role_id
                FROM attendee a
                JOIN role r ON a.role_id = r.role_id
                ORDER BY a.attendee_id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function updateUser(int $userId, string $firstName, string $lastName, string $email, int $roleId): bool {
        $sql = "UPDATE attendee
                SET first_name = :first_name, last_name = :last_name, email = :email, role_id = :role_id
                WHERE attendee_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindParam(':first_name', $firstName, \PDO::PARAM_STR);
        $stmt->bindParam(':last_name', $lastName, \PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, \PDO::PARAM_STR);
        $stmt->bindParam(':role_id', $roleId, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteUser(int $userId): bool {
        $sql = "DELETE FROM attendee WHERE attendee_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getAllRoles(): array {
        $sql = "SELECT * FROM role ORDER BY name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function getRoleId(string $roleName): ?int {
        $sql = "SELECT role_id FROM role WHERE name = :name";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':name', $roleName, \PDO::PARAM_STR);
        $stmt->execute();

        $row = $stmt->fetch();
        return $row ? (int)$row['role_id'] : null;
    }
}
