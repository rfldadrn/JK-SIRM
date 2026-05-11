<?php
session_name('simr_session');
session_start();

require_once '../app/config/Config.php';
require_once '../app/config/Database.php';

// Composer autoload (for Dompdf etc.)
if (file_exists('../vendor/autoload.php')) {
    require_once '../vendor/autoload.php';
}

require_once '../core/Model.php';
require_once '../core/Controller.php';

// Auto-load helpers
foreach (glob('../app/helpers/*.php') as $helper) {
    require_once $helper;
}

// Auto-load models
foreach (glob('../app/models/*.php') as $model) {
    require_once $model;
}

// Auto-load controllers
foreach (glob('../app/controllers/*.php') as $ctrl) {
    require_once $ctrl;
}
foreach (glob('../app/controllers/admin/*.php') as $ctrl) {
    require_once $ctrl;
}

require_once '../core/App.php';
new App();
