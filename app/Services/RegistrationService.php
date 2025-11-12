<?php
namespace App\Services;

use App\Repositories\RegistrationRepositoryPDO;
use App\Repositories\EventRepositoryPDO;
use App\Models\Registration;

class RegistrationService {
    private $registrationRepository;
    private $eventRepository;

    public function __construct() {
        $this->registrationRepository = new RegistrationRepositoryPDO();
        $this->eventRepository = new EventRepositoryPDO();
    }

    public function register($userId, $eventId) {
        $existing = $this->registrationRepository->findByUserAndEvent($userId, $eventId);

        if ($existing) {
            return false;
        }

        $eventData = $this->eventRepository->getEventById($eventId);
        if (!$eventData) {
            return false;
        }

        $registeredCount = (int)$eventData['registered_count'];
        $allowedNumber = (int)$eventData['allowed_number'];

        if ($registeredCount >= $allowedNumber) {
            return false;
        }

        return $this->registrationRepository->create($userId, $eventId);
    }

    public function unregister($userId, $eventId) {
        $existing = $this->registrationRepository->findByUserAndEvent($userId, $eventId);

        if (!$existing) {
            return false;
        }

        return $this->registrationRepository->deleteByUserAndEvent($userId, $eventId);
    }

    public function getUserRegistrations($userId) {
        $registrations = $this->registrationRepository->findByUserId($userId);
        $results = [];

        foreach ($registrations as $regData) {
            $results[] = new Registration(
                0,
                $userId,
                $regData['event_id'],
                ''
            );
        }

        return $results;
    }

    public function isUserRegistered($userId, $eventId) {
        return $this->registrationRepository->findByUserAndEvent($userId, $eventId) !== null;
    }

    public function getEventRegistrationCount($eventId) {
        return $this->registrationRepository->getCountByEventId($eventId);
    }
}
