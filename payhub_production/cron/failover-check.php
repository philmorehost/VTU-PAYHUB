<?php

/**
 * Cron: Failover Check
 * Monitor API provider health and update routing
 * Run: */5 * * * * php /path/to/cron/failover-check.php
 */

require_once __DIR__ . '/../config/config.php';

$db = \PayHub\Core\Database::getInstance([
    'host' => DB_HOST,
    'database' => DB_NAME,
    'username' => DB_USER,
    'password' => DB_PASSWORD,
    'debug' => false
]);

$logger = new \PayHub\Core\Logger($db, LOGS_PATH);

try {
    $logger->info("Failover check started");

    $providers = [
        'datagifting' => 'https://v6.datagifting.com.ng/web/api/ping',
        'clubkonnect' => 'https://api.clubkonnect.com/ping'
    ];

    foreach ($providers as $provider => $url) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 5
        ]);

        $startTime = microtime(true);
        $response = curl_exec($ch);
        $latency = (microtime(true) - $startTime) * 1000;
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $isHealthy = $httpCode === 200;

        // Update routing table
        $db->update('service_routing',
            [
                'last_checked_at' => date('Y-m-d H:i:s'),
                'avg_latency_ms' => intval($latency),
                'success_rate' => $isHealthy ? 100 : 0
            ],
            ['provider_name' => $provider]
        );

        $logger->info("Provider $provider checked: " . ($isHealthy ? 'healthy' : 'down') . " ({$latency}ms)");
    }

    $logger->info("Failover check completed");
} catch (\Exception $e) {
    $logger->error("Failover check error: " . $e->getMessage());
}
