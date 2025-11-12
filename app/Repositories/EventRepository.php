<?php
namespace App\Repositories;

use App\Models\Event;

class EventRepository {
    private static $events = [];
    private static $nextId = 1;

    public function __construct() {
        if (empty(self::$events)) {
            self::$events = [
                1 => new Event(1, 'RIT Hackathon 2025', 'Join us for a 24-hour coding challenge with prizes and free food!', '2025-11-15 09:00:00', 'GCCIS Building', 100, 45),
                2 => new Event(2, 'Career Fair - Tech Companies', 'Meet recruiters from top tech companies. Bring your resume!', '2025-11-20 13:00:00', 'Gordon Field House', 500, 500),
                3 => new Event(3, 'AI & Machine Learning Workshop', 'Learn the fundamentals of ML with hands-on exercises.', '2025-11-25 14:00:00', 'Building 70, Room 2305', 30, 12),
                4 => new Event(4, 'Game Development Showcase', 'Student game developers present their latest projects.', '2025-12-01 18:00:00', 'MAGIC Center', 80, 80),
                5 => new Event(5, 'Cybersecurity Panel Discussion', 'Industry experts discuss the latest in cybersecurity threats.', '2025-12-05 16:00:00', 'Engineering Hall', 150, 67),
            ];
            self::$nextId = 6;
        }
    }

    public function findById($id) {
        return self::$events[$id] ?? null;
    }

    public function getAll() {
        return array_values(self::$events);
    }

    public function create($title, $description, $date, $location, $totalSeats) {
        $id = self::$nextId++;
        $event = new Event($id, $title, $description, $date, $location, $totalSeats, $totalSeats);
        self::$events[$id] = $event;
        return $event;
    }

    public function update($id, $title, $description, $date, $location, $totalSeats) {
        if (!isset(self::$events[$id])) {
            return false;
        }

        $event = self::$events[$id];
        $currentAvailable = $event->getAvailableSeats();
        $currentTotal = $event->getTotalSeats();
        $registered = $currentTotal - $currentAvailable;
        $newAvailable = max(0, $totalSeats - $registered);

        self::$events[$id] = new Event($id, $title, $description, $date, $location, $totalSeats, $newAvailable);
        return true;
    }

    public function delete($id) {
        if (isset(self::$events[$id])) {
            unset(self::$events[$id]);
            return true;
        }
        return false;
    }

    public function decrementSeats($eventId) {
        if (isset(self::$events[$eventId])) {
            $event = self::$events[$eventId];
            $available = $event->getAvailableSeats();
            if ($available > 0) {
                self::$events[$eventId] = new Event(
                    $event->getId(),
                    $event->getTitle(),
                    $event->getDescription(),
                    $event->getDate(),
                    $event->getLocation(),
                    $event->getTotalSeats(),
                    $available - 1
                );
                return true;
            }
        }
        return false;
    }

    public function incrementSeats($eventId) {
        if (isset(self::$events[$eventId])) {
            $event = self::$events[$eventId];
            $available = $event->getAvailableSeats();
            if ($available < $event->getTotalSeats()) {
                self::$events[$eventId] = new Event(
                    $event->getId(),
                    $event->getTitle(),
                    $event->getDescription(),
                    $event->getDate(),
                    $event->getLocation(),
                    $event->getTotalSeats(),
                    $available + 1
                );
                return true;
            }
        }
        return false;
    }
}
