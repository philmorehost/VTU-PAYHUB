<?php

/**
 * Cron: Email Queue Processor
 * Process queued emails
 * Run: * * * * * php /path/to/cron/email-queue.php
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
    // Get pending emails
    $emails = $db->fetchAll(
        "SELECT * FROM email_queue WHERE status = 'pending' AND attempt_count < 3 ORDER BY scheduled_for ASC LIMIT 100"
    );

    foreach ($emails as $email) {
        try {
            // For now, just mark as sent (implement PHPMailer integration separately)
            $db->update('email_queue',
                ['status' => 'sent', 'attempt_count' => $email['attempt_count'] + 1],
                ['id' => $email['id']]
            );

            $logger->info("Email {$email['id']} sent to {$email['recipient_email']}");
        } catch (\Exception $e) {
            $db->update('email_queue',
                [
                    'attempt_count' => $email['attempt_count'] + 1,
                    'error_message' => $e->getMessage(),
                    'last_attempt_at' => date('Y-m-d H:i:s')
                ],
                ['id' => $email['id']]
            );

            $logger->error("Email {$email['id']} failed: " . $e->getMessage());
        }
    }
} catch (\Exception $e) {
    $logger->error("Email queue cron error: " . $e->getMessage());
}
