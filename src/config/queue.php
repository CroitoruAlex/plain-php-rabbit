<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PhpAmqpLib\Connection\AMQPStreamConnection;

function open_channel() {
    $conn = new AMQPStreamConnection('rabbitmq', 5672, 'guest', 'guest');
    $channel = $conn->channel();

    $channel->queue_declare('to_process', false, true, false, false);
    $channel->queue_declare('processed',  false, true, false, false);


    return [$conn, $channel];
}
