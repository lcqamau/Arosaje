<?php
// bin/chat-server.php
require __DIR__ . '/../vendor/autoload.php';

use Ratchet\Server\IoServer;
use App\WebSocket\Chat;

$server = IoServer::factory(
    new Chat(),
    8001
);

$server->run();
?>