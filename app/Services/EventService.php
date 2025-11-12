<?php
namespace App\Services;

use App\Repositories\EventRepositoryPDO;
use App\Repositories\RegistrationRepositoryPDO;
use App\Models\Event;

class EventService {
    private $eventRepository;
    private $registrationRepository;

    public function __construct() {
        $this->eventRepository = new EventRepositoryPDO();
        $this->registrationRepository = new RegistrationRepositoryPDO();
    }

    public function getAllEvents() {
        $eventsData = $this->eventRepository->getAllEventsWithCounts();
        $events = [];

        foreach ($eventsData as $eventData) {
            $registeredCount = (int)$eventData['registered_count'];
            $allowedNumber = (int)$eventData['allowed_number'];
            $availableSeats = $allowedNumber - $registeredCount;

            $events[] = new Event(
                $eventData['event_id'],
                $eventData['event_name'],
                $eventData['description'] ?? '',
                $eventData['start_date'],
                $eventData['venue_name'],
                $allowedNumber,
                $availableSeats
            );
        }

        return $events;
    }

    public function getEventById($id) {
        $eventData = $this->eventRepository->getEventById($id);

        if (!$eventData) {
            return null;
        }

        $registeredCount = (int)$eventData['registered_count'];
        $allowedNumber = (int)$eventData['allowed_number'];
        $availableSeats = $allowedNumber - $registeredCount;

        return new Event(
            $eventData['event_id'],
            $eventData['event_name'],
            $eventData['description'] ?? '',
            $eventData['start_date'],
            $eventData['venue_name'],
            $allowedNumber,
            $availableSeats
        );
    }

    public function createEvent($name, $description, $startDate, $endDate, $allowedNumber, $venueId) {
        return $this->eventRepository->createEvent($name, $description, $startDate, $endDate, $allowedNumber, $venueId);
    }

    public function updateEvent($id, $name, $description, $startDate, $endDate, $allowedNumber, $venueId) {
        return $this->eventRepository->updateEvent($id, $name, $description, $startDate, $endDate, $allowedNumber, $venueId);
    }

    public function deleteEvent($id) {
        return $this->eventRepository->deleteEvent($id);
    }

    public function getAllVenues() {
        return $this->eventRepository->getAllVenues();
    }
}
