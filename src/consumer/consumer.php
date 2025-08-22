<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../src/config/queue.php';

use PhpAmqpLib\Message\AMQPMessage;

[$conn, $channel] = open_channel();

echo "Checking for messages...<br>";

$msg = $channel->basic_get('to_process');

if ($msg) {
    try {
        $payload = json_decode($msg->body, true);

        if (!isset($payload['data'], $payload['filename'])) {
            throw new Exception("Invalid payload.");
        }

        $raw = base64_decode($payload['data'], true);
        if ($raw === false) {
            throw new Exception("Invalid base64 data");
        }

        $processed = processImage($raw);
        if (!$processed) {
            throw new Exception("Failed to process image.");
        }

        $out = json_encode([
            'filename' => 'resized_' . $payload['filename'],
            'data' => $processed
        ]);

        $channel->basic_publish(new AMQPMessage($out), '', 'processed');
        $msg->ack();
        echo "✅ Processed: {$payload['filename']}<br>";

        echo "<a href='download.php'>Download</a><br>";
        echo "Image processed, if you want to download it press here.<br>";

    } catch (Exception $e) {
        echo "Error: {$e->getMessage()}<br>";
        $msg->nack(true);
    }
} else {
    echo "No messages available in the queue.<br>";
    echo "<a href='index.php'>Go back</a>";
}

$channel->close();
$conn->close();


function processImage(string $raw) {
    $src = @imagecreatefromstring($raw);
    
    if (!$src) {
        return false;
    }

    $width  = imagesx($src);
    $height = imagesy($src);

    // Allocate a red color
    $red = imagecolorallocate($src, 255, 0, 0);

    $dotSize = 20; // diameter in pixels
    imagefilledellipse($src, $width - 30, $height - 30, $dotSize, $dotSize, $red);

    $black = imagecolorallocate($src, 0, 0, 0);
    imagestring($src, 5, 10, 10, "Processed", $black);

    ob_start();
    imagejpeg($src, null, 90);
    $processed = ob_get_clean();

    imagedestroy($src);

    return base64_encode($processed);
}

