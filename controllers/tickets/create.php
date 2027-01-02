<?php

use Core\Validator;
use Core\Database;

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

    if (empty($errors)) {

        $config = require base_path('config.php');
        $db = new Database($config['database'], $config['creds']['username'], $config['creds']['password']);

        $db->query("INSERT INTO tickets (title, description, priority, user_id)
            VALUES (:title, :description, :priority, :user_id)", [
            ':title' => $_POST['title'],
            ':description' => $_POST['description'],
            ':priority' => $_POST['priority'],
            ':user_id' => 1
        ]);

        header('Location: /tickets');
        exit();
    }

    
}

view('tickets/create.view.php', [
    'heading' => 'New ticket',
    'errors' => $errors
]);