<?php
namespace App\Repositories;

use App\Models\Model;

class EventRepositoryPDO extends Model {
    public function getAllEventsWithCounts(): array {
        $sql = "
            SELECT e.event_id,
                   e.name AS event_name,
                   e.description,
                   e.start_date,
                   e.end_date,
                   v.name AS venue_name,
                   COUNT(ae.attendee_id) AS registered_count,
                   e.allowed_number
            FROM event e
            JOIN venue v ON e.venue_id = v.venue_id
            LEFT JOIN attendee_event ae ON e.event_id = ae.event_id
            GROUP BY e.event_id, e.name, e.description, e.start_date, e.end_date, v.name, e.allowed_number
            ORDER BY e.start_date ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getEventById(int $eventId): ?array {
        $sql = "
            SELECT e.event_id,
                   e.name AS event_name,
                   e.description,
                   e.start_date,
                   e.end_date,
                   v.name AS venue_name,
                   COUNT(ae.attendee_id) AS registered_count,
                   e.allowed_number
            FROM event e
            JOIN venue v ON e.venue_id = v.venue_id
            LEFT JOIN attendee_event ae ON e.event_id = ae.event_id
            WHERE e.event_id = :event_id
            GROUP BY e.event_id, e.name, e.description, e.start_date, e.end_date, v.name, e.allowed_number
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getAttendeesByEventId(int $eventId): array {
        $sql = "
            SELECT a.attendee_id,
                   a.first_name,
                   a.last_name,
                   a.email,
                   ae.registration_date
            FROM attendee a
            JOIN attendee_event ae ON a.attendee_id = ae.attendee_id
            WHERE ae.event_id = :event_id
            ORDER BY ae.registration_date ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createEvent(string $name, string $description, string $startDate, string $endDate, int $allowedNumber, int $venueId): ?int {
        $sql = "INSERT INTO event (name, description, start_date, end_date, allowed_number, venue_id)
                VALUES (:name, :description, :start_date, :end_date, :allowed_number, :venue_id)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':name', $name, \PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, \PDO::PARAM_STR);
        $stmt->bindParam(':start_date', $startDate, \PDO::PARAM_STR);
        $stmt->bindParam(':end_date', $endDate, \PDO::PARAM_STR);
        $stmt->bindParam(':allowed_number', $allowedNumber, \PDO::PARAM_INT);
        $stmt->bindParam(':venue_id', $venueId, \PDO::PARAM_INT);

        if ($stmt->execute()) {
            return (int)$this->db->lastInsertId();
        }

        return null;
    }

    public function updateEvent(int $eventId, string $name, string $description, string $startDate, string $endDate, int $allowedNumber, int $venueId): bool {
        $sql = "UPDATE event
                SET name = :name, description = :description, start_date = :start_date, end_date = :end_date,
                    allowed_number = :allowed_number, venue_id = :venue_id
                WHERE event_id = :event_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);
        $stmt->bindParam(':name', $name, \PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, \PDO::PARAM_STR);
        $stmt->bindParam(':start_date', $startDate, \PDO::PARAM_STR);
        $stmt->bindParam(':end_date', $endDate, \PDO::PARAM_STR);
        $stmt->bindParam(':allowed_number', $allowedNumber, \PDO::PARAM_INT);
        $stmt->bindParam(':venue_id', $venueId, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function deleteEvent(int $eventId): bool {
        $sql = "DELETE FROM event WHERE event_id = :event_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getAllVenues(): array {
        $sql = "SELECT * FROM venue ORDER BY name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
