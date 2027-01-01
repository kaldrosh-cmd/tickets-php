<?php

use Core\Validator;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (! Validator::string($_POST['title'] ?? '', 3, 100)) {
        $errors['title'] = 'Title must be 3-100 characters.';
    }

    if (! Validator::string($_POST['description'] ?? '', 1, 500)) {
        $errors['description'] = 'Description must be 1-500 characters.';
    }

    if (! in_array($_POST['priority'] ?? '', ['low', 'medium', 'high'], true)) {
        $errors['priority'] = 'Priority must be low, medium or high';
    }

    
}

view('tickets/create.view.php', [
    'heading' => 'New ticket',
    'errors' => $errors
]);