<?php
declare(strict_types=1);

/**
 * Official Zero-Dependency PHP Client for Reachzo API v2 (https://reachzo.online/api/v2)
 */
class ReachzoClient
{
    private string $apiKey;
    private string $apiUrl;
    private int $timeout;

    public function __construct(
        string $apiKey,
        string $apiUrl = 'https://reachzo.online/api/v2',
        int $timeout = 20
    ) {
        $this->apiKey = trim($apiKey);
        $this->apiUrl = rtrim(trim($apiUrl), '/');
        $this->timeout = max(5, $timeout);
    }

    /** Fetch all active services with live INR rates */
    public function services(): array
    {
        return $this->request(['action' => 'services']);
    }

    /** Fetch wallet balance in INR */
    public function balance(): array
    {
        return $this->request(['action' => 'balance']);
    }

    /** Place a standard, custom-comments, or drip-feed order */
    public function addOrder(
        int $serviceId,
        string $link,
        int $quantity,
        ?int $runs = null,
        ?int $intervalMinutes = null,
        ?string $comments = null
    ): array {
        $payload = [
            'action'   => 'add',
            'service'  => $serviceId,
            'link'     => $link,
            'quantity' => $quantity,
        ];
        if ($runs !== null && $runs >= 2) {
            $payload['runs'] = $runs;
            if ($intervalMinutes !== null && $intervalMinutes > 0) {
                $payload['interval'] = $intervalMinutes;
            }
        }
        if ($comments !== null && trim($comments) !== '') {
            $payload['comments'] = $comments;
        }
        return $this->request($payload);
    }

    /** Check status of a single order */
    public function status(int|string $orderId): array
    {
        return $this->request([
            'action' => 'status',
            'order'  => (string)$orderId,
        ]);
    }

    /** Check status of multiple orders (comma-separated) */
    public function multiStatus(array $orderIds): array
    {
        return $this->request([
            'action' => 'status',
            'orders' => implode(',', array_map('strval', $orderIds)),
        ]);
    }

    /** Request a refill on an eligible completed order */
    public function refill(int|string $orderId): array
    {
        return $this->request([
            'action' => 'refill',
            'order'  => (string)$orderId,
        ]);
    }

    /** Check refill request status */
    public function refillStatus(int|string $refillId): array
    {
        return $this->request([
            'action' => 'refill_status',
            'refill' => (string)$refillId,
        ]);
    }

    /** Request cancellation on a cancel-eligible active order */
    public function cancel(int|string $orderId): array
    {
        return $this->request([
            'action' => 'cancel',
            'order'  => (string)$orderId,
        ]);
    }

    private function request(array $params): array
    {
        $params['key'] = $this->apiKey;

        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($params),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_USERAGENT      => 'Reachzo-PHP-SDK/1.0',
        ]);

        $raw = curl_exec($ch);
        $err = curl_error($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw === false) {
            throw new RuntimeException("Reachzo API connection error: {$err}");
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            throw new RuntimeException("Invalid JSON response (HTTP {$code}): " . substr($raw, 0, 200));
        }

        if (isset($decoded['error'])) {
            throw new RuntimeException("Reachzo API error: " . (string)$decoded['error']);
        }

        return $decoded;
    }
}
