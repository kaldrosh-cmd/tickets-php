<?php
use Core\Database;

$config = require base_path('config.php');
$db = new Database($config['database'], $config['creds']['username'], $config['creds']['password']);

$tickets = $db->query("SELECT tickets.id, tickets.title, tickets.priority, tickets.status, tickets.created_at, users.name AS author
FROM tickets
JOIN users ON tickets.user_id = users.id
ORDER BY tickets.created_at DESC, tickets.id DESC")->get();

view('tickets/index.view.php', [
    'heading' => 'Tickets',
    'tickets' => $tickets,
]);
