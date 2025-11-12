<?php
namespace App\Models;

class Registration {
    private $id;
    private $userId;
    private $eventId;
    private $registeredAt;

    public function __construct($id, $userId, $eventId, $registeredAt) {
        $this->id = $id;
        $this->userId = $userId;
        $this->eventId = $eventId;
        $this->registeredAt = $registeredAt;
    }

    public function getId() {
        return $this->id;
    }

    public function getUserId() {
        return $this->userId;
    }

    public function getEventId() {
        return $this->eventId;
    }

    public function getRegisteredAt() {
        return $this->registeredAt;
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'userId' => $this->userId,
            'eventId' => $this->eventId,
            'registeredAt' => $this->registeredAt
        ];
    }
}
