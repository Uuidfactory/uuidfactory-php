# Examples for uuidfactory-php

This folder contains example scripts demonstrating how to use the **uuidfactory-php** PHP client.

## Files

- `basic.php` – Generates UUID v1, v4, v7, GUID, and validates a single UUID.
- `batch.php` – Generates multiple UUIDs at once and validates them in batch.

## Usage

From the project root, install dependencies and run:

```bash
composer install
php examples/basic.php
```

```bash
php examples/batch.php
```

Ensure PHP 7.4+ with `ext-curl` and `ext-json` is available.
