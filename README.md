# EventSync - Event Management System

**Student:** Emanuel
**Instructor:** Professor Kristina Marasović
**Institution:** RIT Croatia
**Course:** ISTE 341 - Server Programming

A modern PHP MVC web application for managing RIT campus events with complete CRUD operations. Built with clean object-oriented architecture, featuring role-based access control, PDO database layer, and a minimal design using RIT brand colors.

## Features

- **Complete CRUD Operations**: Full Create, Read, Update, Delete functionality for Events, Users, Venues, and Registrations
- **Clean MVC Architecture**: Object-oriented design with clear separation of concerns (Controllers, Services, Repositories, Views)
- **PDO Database Layer**: Secure database access with prepared statements and MySQL persistence
- **Role-Based Access Control**: Three distinct user roles (Guest, Attendee, Admin) with different permissions
- **Full Event Management**: Browse, register, and manage event attendance with real-time capacity tracking
- **Comprehensive Admin Panel**:
  - Event CRUD: Create, edit, delete events with venue assignment and capacity management
  - User CRUD: Manage users with role assignment and authentication
  - Venue CRUD: Create and manage event venues with location and capacity
  - Attendee tracking: View registered attendees for each event
- **Authentication & Authorization**: Secure login/logout with session management and password hashing
- **Modern UI/UX**: Minimal design with RIT color theme (#F76902 orange, black, white)
- **Responsive Design**: Mobile-first approach with proper breakpoints
- **PSR-4 Autoloading**: Automatic class loading following PHP standards

## Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL database server
- Web server (Apache/Nginx) or PHP built-in server

### Database Setup

1. Create a MySQL database:
```sql
CREATE DATABASE em;
```

2. Import the database schema:
```bash
mysql -u root -p em < em.sql
```

3. Configure database connection:
   - Copy `config-local.ini` or edit `config.ini`
   - Update database credentials in the `[database]` section

### Running the Application

#### Option 1: PHP Built-in Server
```bash
php -S localhost:8000 -t public
```

#### Option 2: Apache/Nginx
- Point document root to the `public/` directory
- Ensure `.htaccess` is enabled for URL rewriting

### Initial Password Setup

After database setup, visit:
```
http://your-server/update_passwords.php
```

This will set all user passwords to `password123`. **Delete this file after use!**

## Demo Credentials

### Admin Account
- **Email**: admin@rit.edu
- **Password**: password123

### Attendee Accounts
- **Email**: schwabo@rit.edu / jordan@rit.edu / alex@rit.edu
- **Password**: password123

## Routes Overview

| Route | Description | Access |
|-------|-------------|--------|
| `/hub` | Landing page with overview | Public |
| `/events` | Browse all events | Public |
| `/events/show?id=X` | View event details | Public |
| `/signin` | Sign in page | Guest only |
| `/signup` | Registration page | Guest only |
| `/signout` | Logout and end session | Authenticated |
| `/my-registrations` | View registered events | Attendee |
| `/admin/dashboard` | Admin dashboard with stats | Admin only |
| `/admin/events` | Manage all events | Admin only |
| `/admin/events/create` | Create new event form | Admin only |
| `/admin/events/edit?id=X` | Edit existing event | Admin only |
| `/admin/events/delete` | Delete event (POST) | Admin only |
| `/admin/users` | Manage all users | Admin only |
| `/admin/users/create` | Create new user | Admin only |
| `/admin/users/edit?id=X` | Edit user details | Admin only |
| `/admin/users/delete` | Delete user (POST) | Admin only |
| `/admin/venues` | Manage all venues | Admin only |
| `/admin/venues/create` | Create new venue | Admin only |
| `/admin/venues/edit?id=X` | Edit venue details | Admin only |
| `/admin/venues/delete` | Delete venue (POST) | Admin only |
| `/admin/attendees?event_id=X` | View event attendees | Admin only |

## CRUD Operations Summary

### Events CRUD (Admin Only)
| Operation | Route | Method | Description |
|-----------|-------|--------|-------------|
| **Create** | `/admin/events/create` | GET/POST | Create new event with venue, dates, capacity |
| **Read** | `/admin/events` | GET | View all events with registration counts |
| **Read** | `/events/show?id=X` | GET | View single event details |
| **Update** | `/admin/events/edit?id=X` | GET/POST | Edit event information |
| **Delete** | `/admin/events/delete` | POST | Delete event (with confirmation) |

### Users CRUD (Admin Only)
| Operation | Route | Method | Description |
|-----------|-------|--------|-------------|
| **Create** | `/admin/users/create` | GET/POST | Create new user with role assignment |
| **Read** | `/admin/users` | GET | View all users with roles |
| **Update** | `/admin/users/edit?id=X` | GET/POST | Edit user details and role |
| **Delete** | `/admin/users/delete` | POST | Delete user account |

### Venues CRUD (Admin Only)
| Operation | Route | Method | Description |
|-----------|-------|--------|-------------|
| **Create** | `/admin/venues/create` | GET/POST | Create new venue with capacity |
| **Read** | `/admin/venues` | GET | View all venues |
| **Update** | `/admin/venues/edit?id=X` | GET/POST | Edit venue details |
| **Delete** | `/admin/venues/delete` | POST | Delete venue |

### Registrations CRUD (Attendees)
| Operation | Route | Method | Description |
|-----------|-------|--------|-------------|
| **Create** | `/events/show` | POST | Register for event (action=register) |
| **Read** | `/my-registrations` | GET | View user's registered events |
| **Delete** | `/events/show` | POST | Unregister from event (action=unregister) |

**Note**: Registrations do not have an UPDATE operation as the relationship is binary (registered or not registered).

## Project Structure

```
EventSync/
│
├── app/
│   ├── Controllers/              # Handle HTTP requests & routing
│   │   ├── BaseController.php    # Base controller with auth methods
│   │   ├── Controller.php        # Legacy controller (unused)
│   │   ├── HomeController.php    # Hub/landing page
│   │   ├── EventController.php   # Public event views & registration
│   │   ├── UserController.php    # User profile management
│   │   ├── AuthController.php    # Login/logout/signup
│   │   └── AdminController.php   # Admin CRUD operations
│   │
│   ├── Models/                   # Data entities & database base
│   │   ├── Model.php             # PDO database connection base
│   │   ├── User.php              # User entity
│   │   ├── Event.php             # Event entity
│   │   └── Registration.php      # Registration entity
│   │
│   ├── Services/                 # Business logic layer
│   │   ├── AuthService.php       # Authentication logic
│   │   ├── EventService.php      # Event business rules
│   │   ├── RegistrationService.php  # Registration validation
│   │   └── Session.php           # Session management
│   │
│   ├── Repositories/             # Data access layer (PDO)
│   │   ├── EventRepositoryPDO.php        # Event CRUD operations
│   │   ├── UserRepositoryPDO.php         # User CRUD operations
│   │   ├── RegistrationRepositoryPDO.php # Registration CRUD
│   │   └── VenueRepository.php           # Venue CRUD operations
│   │
│   ├── Views/                    # Presentation layer (templates)
│   │   ├── View.php              # View renderer
│   │   ├── inc/                  # Shared components
│   │   │   ├── header.php        # Header with navigation
│   │   │   └── footer.php        # Footer
│   │   └── pages/                # Page templates
│   │       ├── hub.php                   # Landing page
│   │       ├── events.php                # Event listing
│   │       ├── event_detail.php          # Single event view
│   │       ├── signin.php                # Login form
│   │       ├── signup.php                # Registration form
│   │       ├── my_registrations.php      # User's events
│   │       ├── error.php                 # Error page
│   │       ├── admin_dashboard.php       # Admin overview
│   │       ├── admin_events_pdo.php      # Event management table
│   │       ├── admin_event_form.php      # Event create/edit form
│   │       ├── admin_users.php           # User management table
│   │       ├── admin_user_form.php       # User create/edit form
│   │       ├── admin_venues.php          # Venue management table
│   │       ├── admin_venue_form.php      # Venue create/edit form
│   │       └── admin_attendees.php       # Event attendee list
│   │
│   ├── autoload.php              # PSR-4 class autoloader
│   ├── helpers.php               # Helper functions (redirect, etc.)
│   └── Config.php                # Configuration loader (unused)
│
├── public/                       # Web root (document root)
│   ├── index.php                 # Front controller & router
│   ├── .htaccess                 # Apache URL rewriting
│   ├── update_passwords.php      # Password setup utility (delete after use)
│   └── assets/
│       ├── css/
│       │   └── main.css          # Application styles
│       └── js/
│           └── main.js           # Client-side JavaScript
│
├── .env                          # Environment variables (git ignored)
├── config.ini                    # Default database configuration
├── config-local.ini              # Local dev configuration (git ignored)
├── em.sql                        # MySQL database schema & sample data
├── package-lock.json             # NPM dependencies lock
└── README.md                     # This file
```

### Directory Purpose

- **app/Controllers**: Handle incoming HTTP requests, validate input, call services/repositories, and render views
- **app/Models**: Represent data entities and provide database connection base class
- **app/Services**: Contain business logic, coordinate between repositories, enforce business rules
- **app/Repositories**: Interact with database using PDO, execute SQL queries with prepared statements
- **app/Views**: Template files that render HTML, receive data from controllers
- **public/**: Publicly accessible files, web server document root
- **public/assets/**: Static files (CSS, JavaScript, images)

## Architecture Highlights

### MVC Pattern
- **Models**: Pure data objects with getters and business logic
- **Views**: Template files with minimal PHP logic
- **Controllers**: Request handling and orchestration

### Service Layer
- Business logic separated from controllers
- Services coordinate between repositories
- Clean separation of concerns

### Repository Pattern (Data Access Layer)
- Data access abstraction using PDO
- MySQL database for persistent storage
- Prepared statements with parameter binding for SQL injection prevention
- Three PDO repositories: `EventRepositoryPDO`, `UserRepositoryPDO`, `RegistrationRepositoryPDO`
- One standard repository: `VenueRepository`

### CRUD Implementation
All CRUD operations follow a consistent flow:
1. **Controller** receives HTTP request and validates input
2. **Service** (optional) handles business logic
3. **Repository** executes SQL using PDO prepared statements
4. **Database** persists data in MySQL
5. **View** renders response to user

**Security Features**:
- PDO prepared statements prevent SQL injection
- Password hashing using `password_hash()` with bcrypt
- Session-based authentication
- Role-based authorization checks
- Input validation at controller level

### Autoloading
- PSR-4-style autoloader
- No manual `require` statements needed
- Follows PHP standards

## Design Features

### Color Scheme (RIT Branding)
- **Primary**: #F76902 (RIT Orange)
- **Text**: #000000 (Black)
- **Background**: #FFFFFF (White)
- **Sections**: #F4F4F4 (Light Gray)
- **Borders**: #CCCCCC (Mid Gray)

### Typography
- Font Family: "Inter", "Helvetica Neue", sans-serif
- Clean, modern sans-serif for readability
- Proper heading hierarchy

### UI Elements
- Rounded corners (8-12px border-radius)
- Soft shadows for depth
- Smooth transitions and hover states
- Responsive grid layouts
- Mobile-first approach

## Role-Based Features

### Guest (Not Logged In)
- View all events
- View event details
- Prompted to sign in for registration
- Can sign up for a new account

### Attendee (Normal User)
- All guest features
- **Login/logout** functionality
- **Register for events** (with seat availability check)
- **Unregister from events** (frees up seat)
- View personal registrations
- Real-time seat availability updates

### Admin
- All attendee features
- **Event Management**:
  - Create new events with full details (name, description, date range, venue, capacity)
  - Edit existing events (update all event information)
  - Delete events (with confirmation prompt)
  - View event attendees list
- **User Management**:
  - Create new users with role assignment
  - Edit user information and roles
  - Delete users
  - View all registered users
- **Venue Management**:
  - Create new venues with location and capacity
  - Edit venue details
  - Delete venues
  - View all available venues
- **Dashboard Features**:
  - Comprehensive event statistics
  - Registration counts and seat availability
  - Visual progress bars for capacity tracking

## Technical Details

### Session Management
- PHP sessions for authentication state
- Secure user data storage
- Session-based role checking

### Data Persistence
- MySQL database with normalized schema (4 main tables: `attendee`, `event`, `venue`, `attendee_event`)
- PDO for secure database connections with prepared statements
- Foreign key constraints for referential integrity
- Cascading deletes for event registrations
- Sample data includes 5 events, 3 venues, and multiple users with different roles

### Form Handling
- POST requests for mutations
- CSRF consideration (basic implementation)
- Validation and error messages

### Error Handling
- 404 page for invalid routes
- User-friendly error messages
- PDO exception handling for database errors
- Development error reporting enabled

## Database Schema

The application uses a normalized MySQL database with the following tables:

### Tables
1. **role** - User roles (admin, attendee)
2. **attendee** - User accounts with authentication
3. **venue** - Event locations with capacity
4. **event** - Event information with venue assignment and capacity
5. **attendee_event** - Many-to-many relationship for event registrations

### Key Relationships
- `attendee.role_id` → `role.role_id` (Many-to-One)
- `event.venue_id` → `venue.venue_id` (Many-to-One)
- `attendee_event.attendee_id` → `attendee.attendee_id` (Many-to-Many)
- `attendee_event.event_id` → `event.event_id` (Many-to-Many)

### Sample Data
- 5 pre-configured events (Hackathon, Career Fair, AI Workshop, Game Showcase, Security Panel)
- 3 venues (GCCIS Building, Gordon Field House, MAGIC Center)
- Multiple users with admin and attendee roles
- Pre-existing event registrations for demonstration

## Code Examples

### CRUD Flow Example - Creating an Event

```php
// 1. Controller (AdminController.php)
public function createEvent() {
    $this->requireAdmin();  // Authorization check

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Input validation
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        // ... more fields

        if ($name && $startDate && $endDate && $allowedNumber > 0) {
            // Call service layer
            $this->eventService->createEvent($name, $description, ...);
            redirect('/admin/events');
        }
    }

    View::render('pages/admin_event_form', [...]);
}

// 2. Service (EventService.php)
public function createEvent($name, $description, ...) {
    return $this->eventRepository->createEvent($name, $description, ...);
}

// 3. Repository (EventRepositoryPDO.php)
public function createEvent(string $name, string $description, ...): ?int {
    $sql = "INSERT INTO event (name, description, start_date, end_date, ...)
            VALUES (:name, :description, :start_date, :end_date, ...)";

    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':name', $name, \PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, \PDO::PARAM_STR);
    // ... more parameters

    if ($stmt->execute()) {
        return (int)$this->db->lastInsertId();
    }
    return null;
}
```

## Security Best Practices

1. **SQL Injection Prevention**: All queries use PDO prepared statements with bound parameters
2. **Password Security**: Passwords hashed with `password_hash()` using PASSWORD_DEFAULT (bcrypt)
3. **Session Security**: PHP sessions for authentication state management
4. **Authorization**: Role-based access control with `requireAdmin()` and `requireAuth()` checks
5. **Input Validation**: Server-side validation of all user inputs before database operations
6. **XSS Prevention**: Output escaping using `htmlspecialchars()` in all views

## Future Enhancements

- Email notifications for event registrations
- Event search and filtering
- Calendar view for events
- User profile management
- Event capacity waitlist
- Export attendee lists to CSV
- Event categories and tags
- CSRF token implementation