<?php
use Core\Database;

$config = require base_path('config.php');
$db = new Database($config['database'], $config['creds']['username'], $config['creds']['password']);
$id = $_GET['id'] ?? null;
$ticket = $db->query("SELECT tickets.id, tickets.title, tickets.description, tickets.priority,
    tickets.status, tickets.created_at, tickets.user_id, users.name AS author
FROM tickets
JOIN users ON tickets.user_id = users.id
WHERE tickets.id = :id", [':id' => $id])->findOrFail();

$currentUserId = 1;
authorize($currentUserId === $ticket['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->query("DELETE FROM tickets
    WHERE tickets.id = :id", [':id' => $id]);
    header('Location: /tickets');
    exit();
}

view('tickets/show.view.php', [
    'heading' => 'Ticket',
    'ticket' => $ticket,
]);