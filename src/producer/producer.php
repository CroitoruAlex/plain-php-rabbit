<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../src/config/queue.php';

use PhpAmqpLib\Message\AMQPMessage;

$file = $_FILES['photo']['tmp_name'];

if (!$file) {
    http_response_code(400);
    
    exit('no file uploaded');
}

$imageData = base64_encode(file_get_contents($file));
$data = json_encode([
    'filename' => $file,
    'data' => $imageData
]);

[$conn, $channel] = open_channel();

$msg = new AMQPMessage($data);
$channel->basic_publish($msg, '', 'to_process');

$channel->close();
$conn->close();

echo "Image uploaded, if you want to process it press here.<br>";
echo "<a href='consumer.php'>Process</a><br>";
echo "<a href='index.php'>Go back</a>";
