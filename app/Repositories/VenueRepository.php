<?php
namespace App\Repositories;

use App\Models\Model;

class VenueRepository extends Model {
    public function getAllVenues(): array {
        $sql = "SELECT * FROM venue ORDER BY name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getVenueById(int $venueId): ?array {
        $sql = "SELECT * FROM venue WHERE venue_id = :venue_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':venue_id', $venueId, \PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function createVenue(string $name, int $capacity): ?int {
        $sql = "INSERT INTO venue (name, capacity) VALUES (:name, :capacity)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':name', $name, \PDO::PARAM_STR);
        $stmt->bindParam(':capacity', $capacity, \PDO::PARAM_INT);

        if ($stmt->execute()) {
            return (int)$this->db->lastInsertId();
        }
        return null;
    }

    public function updateVenue(int $venueId, string $name, int $capacity): bool {
        $sql = "UPDATE venue SET name = :name, capacity = :capacity WHERE venue_id = :venue_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':venue_id', $venueId, \PDO::PARAM_INT);
        $stmt->bindParam(':name', $name, \PDO::PARAM_STR);
        $stmt->bindParam(':capacity', $capacity, \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteVenue(int $venueId): bool {
        $sql = "DELETE FROM venue WHERE venue_id = :venue_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':venue_id', $venueId, \PDO::PARAM_INT);
        return $stmt->execute();
    }
}
