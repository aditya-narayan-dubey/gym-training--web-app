<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    http_response_code(403);
    exit('Invalid request.');
}
$_SESSION = [];
session_destroy();
redirect('login.php');
