<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PhpAmqpLib\Connection\AMQPStreamConnection;

$connection = new AMQPStreamConnection('rabbitmq', 5672, 'guest', 'guest');
$channel = $connection->channel();

$channel->queue_declare('to_process', false, true, false, false);
$channel->queue_declare('processed', false, true, false, false);

echo "Queues 'to_process' and 'processed' created.\n";

$channel->close();
$connection->close();
