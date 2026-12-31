<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    dd($_POST);
}

view('tickets/create.view.php', [
    'heading' => 'New ticket',
]);