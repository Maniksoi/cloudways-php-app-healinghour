<?php
class HubSpotWebhookHandler {
    private $clientSecret;

    public function __construct() {
        // Set this in Cloudways: Application Settings -> Variables -> HUBSPOT_CLIENT_SECRET
        $this->clientSecret = getenv('HUBSPOT_CLIENT_SECRET') ?: '';
    }

    public function handle() {
        header('Content-Type: application/json');

        $rawBody = file_get_contents('php://input') ?: '';
        $method  = $_SERVER['REQUEST_METHOD'] ?? 'POST';
        $scheme  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host    = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $uri     = $scheme . '://' . $host . ($_SERVER['REQUEST_URI'] ?? '/webhooks/hubspot');

        $sigV3   = $_SERVER['HTTP_X_HUBSPOT_SIGNATURE_V3'] ?? '';
        $ts      = $_SERVER['HTTP_X_HUBSPOT_REQUEST_TIMESTAMP'] ?? '';
        $sigV2   = $_SERVER['HTTP_X_HUBSPOT_SIGNATURE'] ?? '';
        $sigVer  = $_SERVER['HTTP_X_HUBSPOT_SIGNATURE_VERSION'] ?? '';

        $verified = false;
        $via      = 'none';

        if ($sigV3 && $ts) {
            $nowMs = (int) (microtime(true) * 1000);
            if (abs($nowMs - (int)$ts) > 5 * 60 * 1000) {
                http_response_code(401);
                echo json_encode(['ok' => false, 'error' => 'stale timestamp']);
                return;
            }
            $decodedUri = $this->decodeRequiredUrlChars($uri);
            $baseString = $method . $decodedUri . $rawBody . $ts;
            $calc = base64_encode(hash_hmac('sha256', $baseString, $this->clientSecret, true));
            $verified = hash_equals($calc, $sigV3);
            $via = 'v3';
        } elseif ($sigVer === 'v2' && $sigV2) {
            $decodedUri = $this->decodeRequiredUrlChars($uri);
            $baseString = $this->clientSecret + $method + $decodedUri + $rawBody;
            $calc = hash('sha256', $baseString);
            $verified = hash_equals($calc, $sigV2);
            $via = 'v2';
        }

        if (!$verified && $this->clientSecret) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'error' => 'invalid signature', 'via' => $via]);
            return;
        }

        // Parse JSON (HubSpot sends an array of events for app webhooks)
        $json = json_decode($rawBody, true);
        error_log('[HubSpot webhook] ' . $rawBody);

        http_response_code(200);
        echo json_encode(['ok' => true]);
    }

    private function decodeRequiredUrlChars($url) {
        $map = [
            '%3A' => ':','%2F' => '/','%3F' => '?','%40' => '@','%21' => '!',
            '%24' => '$','%27' => "'",'%28' => '(','%29' => ')','%2A' => '*',
            '%2C' => ',', '%3B' => ';'
        ];
        return str_ireplace(array_keys($map), array_values($map), $url);
    }
}
