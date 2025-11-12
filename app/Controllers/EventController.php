<?php
namespace App\Controllers;

use App\Views\View;
use App\Services\EventService;
use App\Services\RegistrationService;

class EventController extends BaseController {
    private $eventService;
    private $registrationService;

    public function __construct() {
        parent::__construct();
        $this->eventService = new EventService();
        $this->registrationService = new RegistrationService();
    }

    public function list() {
        $events = $this->eventService->getAllEvents();
        $user = $this->getCurrentUser();

        View::render('pages/events', [
            'title' => 'All Events - EventSync',
            'events' => $events,
            'user' => $user
        ]);
    }

    public function show() {
        $eventId = $_GET['id'] ?? null;

        if (!$eventId) {
            redirect('/events');
        }

        $event = $this->eventService->getEventById($eventId);

        if (!$event) {
            redirect('/events');
        }

        $user = $this->getCurrentUser();
        $isRegistered = false;
        $message = null;

        if ($user) {
            $isRegistered = $this->registrationService->isUserRegistered($user->getId(), $eventId);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$user) {
                redirect('/signin');
            }

            $action = $_POST['action'] ?? '';

            if ($action === 'register') {
                if ($this->registrationService->register($user->getId(), $eventId)) {
                    $message = 'Successfully registered for event!';
                    $isRegistered = true;
                    $event = $this->eventService->getEventById($eventId);
                } else {
                    $message = 'Unable to register. Event may be full or you are already registered.';
                }
            } elseif ($action === 'unregister') {
                if ($this->registrationService->unregister($user->getId(), $eventId)) {
                    $message = 'Successfully unregistered from event.';
                    $isRegistered = false;
                    $event = $this->eventService->getEventById($eventId);
                } else {
                    $message = 'Unable to unregister.';
                }
            }
        }

        View::render('pages/event_detail', [
            'title' => $event->getTitle() . ' - EventSync',
            'event' => $event,
            'user' => $user,
            'isRegistered' => $isRegistered,
            'message' => $message
        ]);
    }

    public function myRegistrations() {
        $this->requireAuth();

        $user = $this->getCurrentUser();
        $registrations = $this->registrationService->getUserRegistrations($user->getId());

        $events = [];
        foreach ($registrations as $registration) {
            $event = $this->eventService->getEventById($registration->getEventId());
            if ($event) {
                $events[] = $event;
            }
        }

        View::render('pages/my_registrations', [
            'title' => 'My Registrations - EventSync',
            'events' => $events,
            'user' => $user
        ]);
    }
}
