<?php
namespace App\Controllers;

use App\Views\View;
use App\Services\EventService;
use App\Services\RegistrationService;
use App\Repositories\EventRepositoryPDO;
use App\Repositories\UserRepositoryPDO;
use App\Repositories\VenueRepository;

class AdminController extends BaseController {
    private $eventService;
    private $registrationService;

    public function __construct() {
        parent::__construct();
        $this->eventService = new EventService();
        $this->registrationService = new RegistrationService();
    }

    public function dashboard() {
        $this->requireAdmin();

        $events = $this->eventService->getAllEvents();
        $user = $this->getCurrentUser();

        $eventStats = [];
        foreach ($events as $event) {
            $registered = $this->registrationService->getEventRegistrationCount($event->getId());
            $eventStats[$event->getId()] = [
                'event' => $event,
                'registered' => $registered
            ];
        }

        View::render('pages/admin_dashboard', [
            'title' => 'Admin Dashboard - EventSync',
            'eventStats' => $eventStats,
            'user' => $user
        ]);
    }

    public function createEvent() {
        $this->requireAdmin();

        $user = $this->getCurrentUser();
        $error = null;
        $venues = $this->eventService->getAllVenues();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $allowedNumber = (int)($_POST['allowed_number'] ?? 0);
            $venueId = (int)($_POST['venue_id'] ?? 0);

            if ($name && $startDate && $endDate && $allowedNumber > 0 && $venueId > 0) {
                $this->eventService->createEvent($name, $description, $startDate, $endDate, $allowedNumber, $venueId);
                redirect('/admin/events');
            } else {
                $error = 'Please fill in all fields correctly.';
            }
        }

        View::render('pages/admin_event_form', [
            'title' => 'Create Event - EventSync',
            'user' => $user,
            'error' => $error,
            'venues' => $venues,
            'formTitle' => 'Create New Event',
            'submitText' => 'Create Event'
        ]);
    }

    public function editEvent() {
        $this->requireAdmin();

        $eventId = $_GET['id'] ?? null;
        if (!$eventId) {
            redirect('/admin/events');
        }

        $repo = new EventRepositoryPDO();
        $eventData = $repo->getEventById((int)$eventId);
        if (!$eventData) {
            redirect('/admin/events');
        }

        $user = $this->getCurrentUser();
        $error = null;
        $venues = $this->eventService->getAllVenues();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $allowedNumber = (int)($_POST['allowed_number'] ?? 0);
            $venueId = (int)($_POST['venue_id'] ?? 0);

            if ($name && $startDate && $endDate && $allowedNumber > 0 && $venueId > 0) {
                $this->eventService->updateEvent($eventId, $name, $description, $startDate, $endDate, $allowedNumber, $venueId);
                redirect('/admin/events');
            } else {
                $error = 'Please fill in all fields correctly.';
            }
        }

        View::render('pages/admin_event_form', [
            'title' => 'Edit Event - EventSync',
            'user' => $user,
            'eventData' => $eventData,
            'venues' => $venues,
            'error' => $error,
            'formTitle' => 'Edit Event',
            'submitText' => 'Update Event'
        ]);
    }

    public function deleteEvent() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['id'] ?? null;
            if ($eventId) {
                $this->eventService->deleteEvent($eventId);
            }
        }

        redirect('/admin/events');
    }

    public function events() {
        $this->requireAdmin();

        try {
            $repo = new EventRepositoryPDO();
            $events = $repo->getAllEventsWithCounts();
            $user = $this->getCurrentUser();

            View::render('pages/admin_events_pdo', [
                'title' => 'Admin - All Events (PDO)',
                'events' => $events,
                'user' => $user
            ]);
        } catch (\Exception $e) {
            error_log("Error in AdminController::events() - " . $e->getMessage());
            View::render('pages/error', [
                'title' => 'Database Error',
                'message' => 'Unable to load events. Please check database connection.',
                'user' => $this->getCurrentUser()
            ]);
        }
    }

    public function attendees() {
        $this->requireAdmin();

        $eventId = $_GET['id'] ?? null;
        $user = $this->getCurrentUser();

        if (!$eventId) {
            redirect('/admin/events');
            return;
        }

        try {
            $repo = new EventRepositoryPDO();
            $event = $repo->getEventById((int)$eventId);

            if (!$event) {
                redirect('/admin/events');
                return;
            }

            $attendees = $repo->getAttendeesByEventId((int)$eventId);

            View::render('pages/admin_attendees', [
                'title' => 'Event Attendees - EventSync',
                'user' => $user,
                'event' => $event,
                'attendees' => $attendees
            ]);
        } catch (\Exception $e) {
            error_log("Error in AdminController::attendees() - " . $e->getMessage());
            View::render('pages/error', [
                'title' => 'Error',
                'user' => $user,
                'message' => 'Error loading event data'
            ]);
        }
    }

    public function removeAttendee() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventId = $_POST['event_id'] ?? null;
            $attendeeId = $_POST['attendee_id'] ?? null;

            if ($eventId && $attendeeId) {
                $this->registrationService->unregister((int)$attendeeId, (int)$eventId);
            }

            if ($eventId) {
                redirect('/admin/attendees?id=' . $eventId);
            } else {
                redirect('/admin/events');
            }
        } else {
            redirect('/admin/events');
        }
    }

    public function users() {
        $this->requireAdmin();

        $repo = new UserRepositoryPDO();
        $users = $repo->getAllRaw();
        $user = $this->getCurrentUser();

        View::render('pages/admin_users', [
            'title' => 'Manage Users - EventSync',
            'user' => $user,
            'users' => $users
        ]);
    }

    public function createUser() {
        $this->requireAdmin();

        $user = $this->getCurrentUser();
        $error = null;
        $repo = new UserRepositoryPDO();
        $roles = $repo->getAllRoles();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = $_POST['first_name'] ?? '';
            $lastName = $_POST['last_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $roleId = (int)($_POST['role_id'] ?? 0);

            if ($firstName && $lastName && $email && $password && $roleId > 0) {
                $existingUser = $repo->findByEmail($email);
                if ($existingUser) {
                    $error = 'A user with this email already exists.';
                } else {
                    $roleName = '';
                    foreach ($roles as $role) {
                        if ($role['role_id'] == $roleId) {
                            $roleName = $role['name'];
                            break;
                        }
                    }
                    $repo->create($firstName, $lastName, $email, $password, $roleName);
                    redirect('/admin/users');
                }
            } else {
                $error = 'Please fill in all fields correctly.';
            }
        }

        View::render('pages/admin_user_form', [
            'title' => 'Create User - EventSync',
            'user' => $user,
            'error' => $error,
            'roles' => $roles,
            'formTitle' => 'Create New User',
            'submitText' => 'Create User'
        ]);
    }

    public function editUser() {
        $this->requireAdmin();

        $userId = $_GET['id'] ?? null;
        if (!$userId) {
            redirect('/admin/users');
        }

        $repo = new UserRepositoryPDO();
        $userData = $repo->findById((int)$userId);
        if (!$userData) {
            redirect('/admin/users');
        }

        $userArray = $userData->toArray();
        $roles = $repo->getAllRoles();
        $user = $this->getCurrentUser();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = $_POST['first_name'] ?? '';
            $lastName = $_POST['last_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $roleId = (int)($_POST['role_id'] ?? 0);

            if ($firstName && $lastName && $email && $roleId > 0) {
                $repo->updateUser((int)$userId, $firstName, $lastName, $email, $roleId);
                redirect('/admin/users');
            } else {
                $error = 'Please fill in all fields correctly.';
            }
        }

        View::render('pages/admin_user_form', [
            'title' => 'Edit User - EventSync',
            'user' => $user,
            'userData' => $userArray,
            'roles' => $roles,
            'error' => $error,
            'formTitle' => 'Edit User',
            'submitText' => 'Update User'
        ]);
    }

    public function deleteUser() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_POST['id'] ?? null;
            if ($userId) {
                $repo = new UserRepositoryPDO();
                $repo->deleteUser((int)$userId);
            }
        }

        redirect('/admin/users');
    }

    public function venues() {
        $this->requireAdmin();

        $repo = new VenueRepository();
        $venues = $repo->getAllVenues();
        $user = $this->getCurrentUser();

        View::render('pages/admin_venues', [
            'title' => 'Manage Venues - EventSync',
            'user' => $user,
            'venues' => $venues
        ]);
    }

    public function createVenue() {
        $this->requireAdmin();

        $user = $this->getCurrentUser();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $capacity = (int)($_POST['capacity'] ?? 0);

            if ($name && $capacity > 0) {
                $repo = new VenueRepository();
                $repo->createVenue($name, $capacity);
                redirect('/admin/venues');
            } else {
                $error = 'Please fill in all fields correctly.';
            }
        }

        View::render('pages/admin_venue_form', [
            'title' => 'Create Venue - EventSync',
            'user' => $user,
            'error' => $error,
            'formTitle' => 'Create New Venue',
            'submitText' => 'Create Venue'
        ]);
    }

    public function editVenue() {
        $this->requireAdmin();

        $venueId = $_GET['id'] ?? null;
        if (!$venueId) {
            redirect('/admin/venues');
        }

        $repo = new VenueRepository();
        $venueData = $repo->getVenueById((int)$venueId);
        if (!$venueData) {
            redirect('/admin/venues');
        }

        $user = $this->getCurrentUser();
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $capacity = (int)($_POST['capacity'] ?? 0);

            if ($name && $capacity > 0) {
                $repo->updateVenue((int)$venueId, $name, $capacity);
                redirect('/admin/venues');
            } else {
                $error = 'Please fill in all fields correctly.';
            }
        }

        View::render('pages/admin_venue_form', [
            'title' => 'Edit Venue - EventSync',
            'user' => $user,
            'venueData' => $venueData,
            'error' => $error,
            'formTitle' => 'Edit Venue',
            'submitText' => 'Update Venue'
        ]);
    }

    public function deleteVenue() {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $venueId = $_POST['id'] ?? null;
            if ($venueId) {
                $repo = new VenueRepository();
                $repo->deleteVenue((int)$venueId);
            }
        }

        redirect('/admin/venues');
    }
}
