<?php
namespace App\Models;

class Event {
    private $id;
    private $title;
    private $description;
    private $date;
    private $location;
    private $totalSeats;
    private $availableSeats;

    public function __construct($id, $title, $description, $date, $location, $totalSeats, $availableSeats) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->date = $date;
        $this->location = $location;
        $this->totalSeats = $totalSeats;
        $this->availableSeats = $availableSeats;
    }

    public function getId() {
        return $this->id;
    }

    public function getTitle() {
        return $this->title;
    }

    public function getDescription() {
        return $this->description;
    }

    public function getDate() {
        return $this->date;
    }

    public function getLocation() {
        return $this->location;
    }

    public function getTotalSeats() {
        return $this->totalSeats;
    }

    public function getAvailableSeats() {
        return $this->availableSeats;
    }

    public function hasSeatsAvailable() {
        return $this->availableSeats > 0;
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'date' => $this->date,
            'location' => $this->location,
            'totalSeats' => $this->totalSeats,
            'availableSeats' => $this->availableSeats
        ];
    }
}
