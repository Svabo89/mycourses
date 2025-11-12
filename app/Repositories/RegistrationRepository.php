<?php
namespace App\Repositories;

use App\Models\Registration;

class RegistrationRepository {
    private static $registrations = [];
    private static $nextId = 1;

    public function __construct() {
        if (empty(self::$registrations)) {
            self::$registrations = [
                1 => new Registration(1, 1, 1, '2025-10-01 10:30:00'),
                2 => new Registration(2, 1, 3, '2025-10-02 14:15:00'),
            ];
            self::$nextId = 3;
        }
    }

    public function findByUserAndEvent($userId, $eventId) {
        foreach (self::$registrations as $registration) {
            if ($registration->getUserId() == $userId && $registration->getEventId() == $eventId) {
                return $registration;
            }
        }
        return null;
    }

    public function findByUserId($userId) {
        $results = [];
        foreach (self::$registrations as $registration) {
            if ($registration->getUserId() == $userId) {
                $results[] = $registration;
            }
        }
        return $results;
    }

    public function findByEventId($eventId) {
        $results = [];
        foreach (self::$registrations as $registration) {
            if ($registration->getEventId() == $eventId) {
                $results[] = $registration;
            }
        }
        return $results;
    }

    public function create($userId, $eventId) {
        $id = self::$nextId++;
        $registration = new Registration($id, $userId, $eventId, date('Y-m-d H:i:s'));
        self::$registrations[$id] = $registration;
        return $registration;
    }

    public function delete($id) {
        if (isset(self::$registrations[$id])) {
            unset(self::$registrations[$id]);
            return true;
        }
        return false;
    }

    public function deleteByUserAndEvent($userId, $eventId) {
        foreach (self::$registrations as $id => $registration) {
            if ($registration->getUserId() == $userId && $registration->getEventId() == $eventId) {
                unset(self::$registrations[$id]);
                return true;
            }
        }
        return false;
    }
}
