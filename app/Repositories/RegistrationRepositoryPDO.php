<?php
namespace App\Repositories;

use App\Models\Model;

class RegistrationRepositoryPDO extends Model {
    public function findByUserAndEvent(int $userId, int $eventId): ?array {
        $sql = "SELECT * FROM attendee_event
                WHERE attendee_id = :user_id AND event_id = :event_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByUserId(int $userId): array {
        $sql = "SELECT ae.*, e.name as event_name, e.start_date, e.end_date, v.name as venue_name
                FROM attendee_event ae
                JOIN event e ON ae.event_id = e.event_id
                JOIN venue v ON e.venue_id = v.venue_id
                WHERE ae.attendee_id = :user_id
                ORDER BY e.start_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findByEventId(int $eventId): array {
        $sql = "SELECT ae.*, a.first_name, a.last_name, a.email
                FROM attendee_event ae
                JOIN attendee a ON ae.attendee_id = a.attendee_id
                WHERE ae.event_id = :event_id
                ORDER BY a.last_name, a.first_name";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function create(int $userId, int $eventId): bool {
        $sql = "INSERT INTO attendee_event (attendee_id, event_id)
                VALUES (:user_id, :event_id)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function deleteByUserAndEvent(int $userId, int $eventId): bool {
        $sql = "DELETE FROM attendee_event
                WHERE attendee_id = :user_id AND event_id = :event_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getCountByEventId(int $eventId): int {
        $sql = "SELECT COUNT(*) as count FROM attendee_event WHERE event_id = :event_id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':event_id', $eventId, \PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch();
        return (int)$result['count'];
    }
}
