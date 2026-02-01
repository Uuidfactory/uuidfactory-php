# uuidfactory-php

**PHP client for UUIDFactory API – generate and validate UUIDs online**

[UUIDFactory website](https://uuidfactory.com) | [API Documentation](https://uuidfactory.com/api) | [Online Validator](https://uuidfactory.com/validator) | [Online Generator](https://uuidfactory.com/generator)

---

## Overview

`uuidfactory-php` is the official **PHP client** for the **UUIDFactory API**.  
Easily generate and validate UUIDs in your PHP projects. Supports UUID versions v1, v4, v7, GUID, batch generation, and batch validation, with seamless integration with the [UUIDFactory online tools](https://uuidfactory.com).

**Key Features:**

- Generate UUID v1, v4, v7, and GUID programmatically  
- Validate single UUIDs or multiple UUIDs at once  
- Generate multiple UUIDs at once (batch generation)  
- Simple, lightweight PHP client using cURL  
- Works with [UUIDFactory API](https://uuidfactory.com/api)  

---

## Requirements

- PHP 7.4+
- `ext-curl`
- `ext-json`

---

## Installation

Install via Composer:

```bash
composer require uuidfactory/uuidfactory-php
```

---

## Usage

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use UuidFactory\UuidFactoryClient;

$client = new UuidFactoryClient();

// Generate a UUID v4
$uuid = $client->generateV4();
echo "Generated UUID v4: " . $uuid . "\n";

// Generate multiple UUIDs
$uuids = $client->generateMultiple('v4', 5);
print_r($uuids);

// Validate a single UUID
$result = $client->validate($uuids[0]);
echo "Is single UUID valid? " . ($result['status'] === 'valid' ? 'yes' : 'no') . "\n";

// Validate multiple UUIDs at once
$validationResults = $client->validateMultiple($uuids);
print_r($validationResults);
```

---

## Available Methods

| Method                                       | Description                                                                                                   |
|----------------------------------------------|---------------------------------------------------------------------------------------------------------------|
| `generateV1()`                               | Generate UUID version 1                                                                                       |
| `generateV4()`                               | Generate UUID version 4 (random)                                                                              |
| `generateV7()`                               | Generate UUID version 7                                                                                       |
| `generateGUID()`                             | Generate a GUID                                                                                               |
| `generateMultiple(string $type, int $count)` | Generate multiple UUIDs of the given type (`v1`, `v4`, `v7`, `guid`)                                          |
| `validate(string $uuid)`                     | Validate if a string is a valid UUID; returns `['uuid' => ..., 'status' => 'valid'|'invalid', 'type' => ...]` |
| `validateMultiple(array $uuids)`             | Validate multiple UUIDs at once                                                                               |

---

## Examples

Check the `examples/` folder for ready-to-run PHP scripts:

- `examples/basic.php` – Generate and validate single UUIDs  
- `examples/batch.php` – Generate and validate multiple UUIDs at once  

Run from project root after `composer install`:

```bash
php examples/basic.php
php examples/batch.php
```

### Uruchomienie w Dockerze

W katalogu projektu:

```bash
docker compose run --rm php composer install
docker compose run --rm php php examples/basic.php
docker compose run --rm php php examples/batch.php
```

---

## Use Cases

- Quick UUID generation for PHP backend projects  
- Validating single or multiple UUIDs before database insertion  
- Generating multiple UUIDs for bulk operations  
- Integration in Laravel, Symfony, or plain PHP apps  

---

## Links & References

- [Official UUIDFactory Website](https://uuidfactory.com)  
- [Online UUID Generator](https://uuidfactory.com/generator)  
- [UUID Validator](https://uuidfactory.com/validator)  
- [UUID API Documentation](https://uuidfactory.com/api)  

---

## License

This project is licensed under the [MIT License](LICENSE).
