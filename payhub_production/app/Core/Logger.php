<?php

namespace PayHub\Core;

/**
 * Logger
 * Audit and error logging
 */
class Logger
{
    private $db;
    private $logPath;

    public function __construct($db, $logPath = null)
    {
        $this->db = $db;
        $this->logPath = $logPath ?? __DIR__ . '/../../logs';
    }

    /**
     * Log audit action
     */
    public function audit($adminId, $actionType, $resourceType, $resourceId, $oldValues = [], $newValues = [])
    {
        $this->db->insert('audit_logs', [
            'admin_id' => $adminId,
            'action_type' => $actionType,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($newValues),
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500)
        ]);
    }

    /**
     * Log transaction
     */
    public function transaction($userId, $transactionId, $type, $amount, $status, $reference = null)
    {
        $message = "[{$type}] User {$userId} - Amount: {$amount} - Status: {$status} - Ref: {$reference}";
        $this->writeLog('transaction.log', $message);
    }

    /**
     * Log error
     */
    public function error($message, $exception = null)
    {
        $logMessage = "[ERROR] {$message}";
        
        if ($exception) {
            $logMessage .= " | Exception: " . $exception->getMessage();
            $logMessage .= " | Trace: " . $exception->getTraceAsString();
        }

        $this->writeLog('error.log', $logMessage);
    }

    /**
     * Log info
     */
    public function info($message)
    {
        $this->writeLog('app.log', "[INFO] {$message}");
    }

    /**
     * Write to log file
     */
    private function writeLog($filename, $message)
    {
        $timestamp = date('Y-m-d H:i:s');
        $logFile = $this->logPath . '/' . $filename;

        $content = "[{$timestamp}] {$message}" . PHP_EOL;

        if (is_writable($this->logPath)) {
            file_put_contents($logFile, $content, FILE_APPEND);
        }
    }
}
