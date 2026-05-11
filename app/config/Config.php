<?php
// APP
define('APP_NAME',    'SIMR UNP');
define('BASE_URL',    'http://localhost/SIMR/public');
define('UPLOAD_PATH', __DIR__ . '/../../public/uploads/');
define('UPLOAD_URL',  BASE_URL . '/uploads/');

// DATABASE
define('DB_HOST', 'localhost');
define('DB_NAME', 'simr');
define('DB_USER', 'root');
define('DB_PASS', '');

// SESSION
define('SESSION_NAME',    'simr_session');
define('SESSION_TIMEOUT', 7200);

// UPLOAD
define('MAX_FILE_SIZE',   5 * 1024 * 1024);
define('ALLOWED_TYPES',   ['pdf', 'doc', 'docx']);

// RISK THRESHOLD
define('EWS_THRESHOLD', 15);
define('ESKALASI_DAYS', 7);

// PAGINATION
define('PER_PAGE', 15);
