<?php
session_start();
define("BASE_PATH", __DIR__);
define('BASE_URL', '/aroma_oil');

require_once BASE_PATH . "/app/core/app.php";
require_once BASE_PATH . "/app/core/Modal.php";
require_once BASE_PATH . "/app/core/Controller.php";
require_once BASE_PATH . "/app/core/utilities.php";
require_once BASE_PATH . "/app/core/sendEmail.php";
require_once BASE_PATH . "/app/core/PayOSService.php";

function checkLogin() {
    return isset($_SESSION['account']);
}

function checkAdmin() {
    return isset($_SESSION['account']) 
        && isset($_SESSION['account']['role']) 
        && $_SESSION['account']['role'] === 'admin';
}

$app = new App();
