<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../src/config/queue.php';

[$conn, $channel] = open_channel();

$msg = $channel->basic_get('processed');

if ($msg) {
    $payload = json_decode($msg->body, true);

    if (!isset($payload['data'], $payload['filename'])) {
        http_response_code(500);
        exit('Invalid payload.');
    }

    $imageData = base64_decode($payload['data'], true);
    if ($imageData === false) {
        http_response_code(500);
        exit('Invalid image data.');
    }

    $filename = basename($payload['filename']);
    header('Content-Type: image/jpeg');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . strlen($imageData));
    echo $imageData;

    echo "Image downloaded, if you want to process it press here.<br>";
    echo "<a href='index.php'>Go back</a>";

    $msg->ack();
} else {
    http_response_code(404);
    echo "No processed image available for download.";
}

$channel->close();
$conn->close();
