# tickets-php

A small PHP app that handles tickets from people. (for reporting broken equipment)

## Requirements

- PHP 8 with pdo_mysql
- MySQL 8 and a user with access to tickets_app

## Setup

1. Create the database:
    `mysql -u app -p < schema.sql`
2. Copy the config and set your password:
    `cp config.example.php config.php`
3. Start the server:
    `php -S localhost:8000 -t public`
4. Open http://localhost:8000/tickets

## Features
- Ticket list
- Sorted by id and date of creation
- Submitting tickets
- Deleting tickets
- Checking correctnes of the date by the server
- Cannot delete someone else's ticket