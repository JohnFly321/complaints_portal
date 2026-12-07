<?php
require_once 'config/constants.php';
require_once 'config/Database.php';
require_once 'classes/Auth.php';
require_once 'classes/Ticket.php';

$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);
$auth->checkRole(['student', 'staff', 'admin']);

$ticketNo = isset($_GET['ticket_no']) && is_string($_GET['ticket_no']) ? trim($_GET['ticket_no']) : '';
$ticket = $ticketNo === '' ? false : (new Ticket($conn))->getTicketByNo($ticketNo);

if (!$ticket || empty($ticket['evidence_file'])) {
    http_response_code(404);
    exit;
}

if ($_SESSION['role'] === 'student' && (int) $ticket['user_id'] !== (int) $_SESSION['user_id']) {
    http_response_code(404);
    exit;
}

$uploadsDirectory = realpath(UPLOAD_DIR);
$filename = basename($ticket['evidence_file']);
$filePath = realpath(UPLOAD_DIR . $filename);
$extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
$contentTypes = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'pdf' => 'application/pdf'
];

if (!$uploadsDirectory || !$filePath || !is_file($filePath)
    || stripos($filePath, $uploadsDirectory . DIRECTORY_SEPARATOR) !== 0
    || !isset($contentTypes[$extension])) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $contentTypes[$extension]);
header('Content-Disposition: inline; filename="complaint-evidence.' . $extension . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
readfile($filePath);
exit;
