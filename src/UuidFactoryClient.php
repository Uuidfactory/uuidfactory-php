<?php

declare(strict_types=1);

namespace UuidFactory;

/**
 * PHP client for UUIDFactory API – generate and validate UUIDs online.
 * @see https://uuidfactory.com/api
 */
final class UuidFactoryClient
{
    private const API_PATH = [
        'v1'   => 'version1',
        'v4'   => 'version4',
        'v7'   => 'version7',
        'guid' => 'guid',
    ];

    private const USER_AGENT = 'uuidfactory-php/1.0';

    private string $baseUrl;

    public function __construct(string $baseUrl = 'https://uuidfactory.com/api')
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /** Generate UUID version 1 (time-based). */
    public function generateV1(): string
    {
        return $this->fetchUuid('v1');
    }

    /** Generate UUID version 4 (random). */
    public function generateV4(): string
    {
        return $this->fetchUuid('v4');
    }

    /** Generate UUID version 7 (time-ordered). */
    public function generateV7(): string
    {
        return $this->fetchUuid('v7');
    }

    /** Generate GUID (same as v4). */
    public function generateGUID(): string
    {
        return $this->fetchUuid('guid');
    }

    /**
     * Generate multiple UUIDs.
     * @param 'v1'|'v4'|'v7'|'guid' $type
     * @param int $count Up to 10,000
     * @return list<string>
     */
    public function generateMultiple(string $type, int $count): array
    {
        $path = self::API_PATH[$type] ?? $type;
        $url  = $this->baseUrl . '/' . $path . '/' . $count;
        $data = $this->request($url);
        if (is_array($data)) {
            return array_values($data);
        }
        if (is_object($data) && isset($data->uuids) && is_array($data->uuids)) {
            return $data->uuids;
        }
        return [];
    }

    /**
     * Validate a single UUID. Returns full API response: uuid, status, type.
     * @return array{uuid: string, status: 'valid'|'invalid', type: string}
     */
    public function validate(string $uuid): array
    {
        $url  = $this->baseUrl . '/validate/' . rawurlencode($uuid);
        $data = $this->request($url);
        $obj  = is_object($data) ? $data : (object) [];
        return [
            'uuid'   => $obj->uuid ?? $uuid,
            'status' => ($obj->status ?? '') === 'valid' ? 'valid' : 'invalid',
            'type'   => $obj->type ?? '',
        ];
    }

    /**
     * Validate multiple UUIDs (calls validate for each).
     * @param list<string> $uuids
     * @return list<array{uuid: string, status: 'valid'|'invalid', type: string}>
     */
    public function validateMultiple(array $uuids): array
    {
        $results = [];
        foreach ($uuids as $uuid) {
            $results[] = $this->validate($uuid);
        }
        return $results;
    }

    private function fetchUuid(string $type): string
    {
        $path = self::API_PATH[$type] ?? $type;
        $url  = $this->baseUrl . '/' . $path;
        $data = $this->request($url, false);
        if (is_array($data) && count($data) > 0) {
            return (string) $data[0];
        }
        if (is_object($data) && isset($data->uuid)) {
            return (string) $data->uuid;
        }
        throw new \RuntimeException('Invalid API response: expected UUID array or object');
    }

    /**
     * @return array<string, mixed>|list<mixed>|object
     */
    private function request(string $url, bool $throwOnHttpError = true)
    {
        $ch = curl_init($url);
        if ($ch === false) {
            throw new \RuntimeException('curl_init failed');
        }
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'User-Agent: ' . self::USER_AGENT,
                'Accept: application/json',
            ],
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 30,
        ]);
        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $error = curl_error($ch);
        unset($ch);

        if ($response === false) {
            throw new \RuntimeException('Request failed: ' . $error);
        }

        if (strpos($contentType, 'application/json') === false) {
            throw new \RuntimeException(
                'Expected JSON from ' . $url . ', got ' . $contentType . '. Response: ' . substr($response, 0, 200)
            );
        }

        $decoded = json_decode($response, false);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('JSON decode error: ' . json_last_error_msg());
        }

        if ($throwOnHttpError && $httpCode >= 400) {
            $message = is_object($decoded) && isset($decoded->message) ? $decoded->message : 'API error: ' . $httpCode;
            throw new \RuntimeException((string) $message);
        }

        return $decoded;
    }
}
