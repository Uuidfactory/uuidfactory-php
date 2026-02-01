<?php

require_once __DIR__ . '/../vendor/autoload.php';

use UuidFactory\UuidFactoryClient;

$client = new UuidFactoryClient();

// Generate UUIDs
$uuidV1 = $client->generateV1();
$uuidV4 = $client->generateV4();
$uuidV7 = $client->generateV7();
$guid   = $client->generateGUID();

echo "UUID v1: " . $uuidV1 . "\n";
echo "UUID v4: " . $uuidV4 . "\n";
echo "UUID v7: " . $uuidV7 . "\n";
echo "GUID: " . $guid . "\n";

// Validate single UUID (full result: uuid, status, type)
$validation = $client->validate($uuidV4);
echo "Validate UUID v4: " . json_encode($validation, JSON_PRETTY_PRINT) . "\n";
echo "Is UUID v4 valid? " . ($validation['status'] === 'valid' ? 'yes' : 'no') . "\n";
