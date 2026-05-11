<?php
/**
 * Cron job untuk Early Warning System dan Reminder
 * Jalankan via cron: php /path/to/SIMR/cron/run.php
 */
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/app/config/Config.php';
require_once BASE_PATH . '/app/config/Database.php';
require_once BASE_PATH . '/core/Model.php';

// Load helpers & models
foreach (glob(BASE_PATH . '/app/helpers/*.php') as $f) require_once $f;
foreach (glob(BASE_PATH . '/app/models/*.php') as $f) require_once $f;

echo "[" . date('Y-m-d H:i:s') . "] Running EWS check...\n";
EarlyWarning::checkAndNotify();
echo "[" . date('Y-m-d H:i:s') . "] Running escalation check...\n";
EarlyWarning::checkEskalasi();
echo "[" . date('Y-m-d H:i:s') . "] Running mitigation reminder...\n";
EarlyWarning::checkReminderMitigasi();
echo "[" . date('Y-m-d H:i:s') . "] Done.\n";
