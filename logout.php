<?php
require_once 'config/constants.php';
require_once 'config/Database.php';
require_once 'classes/Auth.php';

$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);

$auth->logout();
?>