<?php

function redirect($path) {
    header("Location: $path");
    exit;
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['user']['role'] === 'admin';
}

function isAttendee() {
    return isLoggedIn() && $_SESSION['user']['role'] === 'attendee';
}
