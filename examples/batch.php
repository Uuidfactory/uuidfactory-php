<?php

require_once __DIR__ . '/../vendor/autoload.php';

use UuidFactory\UuidFactoryClient;

$client = new UuidFactoryClient();

// Generate multiple UUIDs
$batchUuids = $client->generateMultiple('v4', 5);
echo "Batch generated UUIDs: " . json_encode($batchUuids, JSON_PRETTY_PRINT) . "\n";

// Validate multiple UUIDs
$validationResults = $client->validateMultiple($batchUuids);
echo "Batch validation results: " . json_encode($validationResults, JSON_PRETTY_PRINT) . "\n";
