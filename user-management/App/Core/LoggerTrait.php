<?php
namespace App\Core;

trait LoggerTrait
{
    /**
     * Appends a timestamped line to logs/activity.log
     */
    public function logActivity(string $message): void
    {
        $logDir  = __DIR__ . '/../../logs';
        $logFile = $logDir . '/activity.log';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }
}
