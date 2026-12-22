<?php

const BASE_PATH = __DIR__ . '/../';
require BASE_PATH . 'Core/functions.php';

spl_autoload_register(function ($class){
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    require BASE_PATH . $class . '.php';
});

require BASE_PATH . 'Core/router.php';

SELECT tickets.id, tickets.title, tickets.priority, tickets.status, tickets.created_at, users.name AS author
FROM tickets
JOIN users ON tickets.user_id = users.id
ORDER BY tickets.created_at DESC;