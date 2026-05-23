<?php

/**
 * Cron: Settlement Processing
 * Process automatic wallet settlements
 * Run: 0 * * * * php /path/to/cron/settlement.php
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
    $logger->info("Settlement cron started");

    // Get pending settlements
    $settlements = $db->fetchAll(
        "SELECT * FROM settlements WHERE status = 'pending' AND settlement_date <= NOW()"
    );

    foreach ($settlements as $settlement) {
        try {
            $db->beginTransaction();

            // Process settlement (credit wallet)
            $db->update('wallets',
                ['balance' => new \PDOExpression('balance + ' . $settlement['amount'])],
                ['user_id' => $settlement['user_id']]
            );

            // Update settlement status
            $db->update('settlements',
                ['status' => 'completed', 'completed_at' => date('Y-m-d H:i:s')],
                ['id' => $settlement['id']]
            );

            // Send notification email
            $db->insert('email_queue', [
                'user_id' => $settlement['user_id'],
                'subject' => 'Settlement Completed',
                'template_name' => 'settlement_completed',
                'template_data' => json_encode(['amount' => $settlement['amount']])
            ]);

            $db->commit();

            $logger->info("Settlement {$settlement['id']} processed");
        } catch (\Exception $e) {
            $db->rollback();
            $logger->error("Settlement {$settlement['id']} failed: " . $e->getMessage());
        }
    }

    $logger->info("Settlement cron completed successfully");
} catch (\Exception $e) {
    $logger->error("Settlement cron error: " . $e->getMessage(), $e);
}
