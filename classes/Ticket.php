<?php
class Ticket {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    private function generateTicketNo() {
        $prefix = "TCK-" . date('Y') . "-";
        $random = strtoupper(substr(uniqid(), -5));
        return $prefix . $random;
    }

    public function createTicket($data, $file) {
        $ticket_no = $this->generateTicketNo();
        $user_id = $_SESSION['user_id'];
        $category_id = $data['category_id'];
        $subject = htmlspecialchars(strip_tags($data['subject']));
        $description = htmlspecialchars(strip_tags($data['description']));
        $priority = $data['priority'];
        $is_anonymous = isset($data['is_anonymous']) ? 1 : 0;
        
        $file_name = null;
        $file_error = isset($file['error']) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;
        if ($file_error !== UPLOAD_ERR_NO_FILE) {
            if ($file_error !== UPLOAD_ERR_OK) {
                return "Evidence could not be uploaded. Check the file size and try again.";
            }

            $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
            $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
            if (in_array($ext, $allowed, true) && ($file['size'] ?? 0) <= 5000000) {
                $file_name = uniqid('evidence_', true) . '.' . $ext;
                $destination = UPLOAD_DIR . $file_name;
                if (!move_uploaded_file($file['tmp_name'] ?? '', $destination)) {
                    return "File upload failed.";
                }
            } else {
                return "Evidence must be a JPG, PNG or PDF no larger than 5MB.";
            }
        }

        $query = "INSERT INTO tickets (ticket_no, user_id, category_id, subject, description, evidence_file, is_anonymous, priority) 
                  VALUES (:ticket_no, :user_id, :category_id, :subject, :description, :evidence_file, :is_anonymous, :priority)";
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([
            ':ticket_no' => $ticket_no,
            ':user_id' => $user_id,
            ':category_id' => $category_id,
            ':subject' => $subject,
            ':description' => $description,
            ':evidence_file' => $file_name,
            ':is_anonymous' => $is_anonymous,
            ':priority' => $priority
        ])) {
            $this->logAction($ticket_no, $user_id, "Ticket created.", 'created');
            return $ticket_no;
        }
        return false;
    }

    public function getTicketsByUser($user_id) {
        $query = "SELECT t.*, c.name as category_name FROM tickets t JOIN categories c ON t.category_id = c.id WHERE t.user_id = :user_id ORDER BY t.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function getStats($user_id, $role) {
        $where = ($role == 'student') ? "WHERE user_id = :user_id" : "";
        $params = ($role == 'student') ? [':user_id' => $user_id] : [];
        $stats = ['total' => 0, 'pending' => 0, 'progress' => 0, 'resolved' => 0];

        $query = "SELECT COUNT(*) FROM tickets $where";
        $stmt = $this->conn->prepare($query); $stmt->execute($params); $stats['total'] = $stmt->fetchColumn();

        $query = "SELECT COUNT(*) FROM tickets $where " . ($where ? "AND" : "WHERE") . " status = 'Pending'";
        $stmt = $this->conn->prepare($query); $stmt->execute($params); $stats['pending'] = $stmt->fetchColumn();

        $query = "SELECT COUNT(*) FROM tickets $where " . ($where ? "AND" : "WHERE") . " status IN ('Under Review', 'In Progress')";
        $stmt = $this->conn->prepare($query); $stmt->execute($params); $stats['progress'] = $stmt->fetchColumn();

        $query = "SELECT COUNT(*) FROM tickets $where " . ($where ? "AND" : "WHERE") . " status = 'Resolved'";
        $stmt = $this->conn->prepare($query); $stmt->execute($params); $stats['resolved'] = $stmt->fetchColumn();

        return $stats;
    }

    public function getCategories() {
        $query = "SELECT id, name FROM categories ORDER BY name ASC";
        return $this->conn->query($query)->fetchAll();
    }

    private function logAction($ticket_no, $user_id, $message, $type) {
        $stmt = $this->conn->prepare("SELECT id FROM tickets WHERE ticket_no = :ticket_no");
        $stmt->execute([':ticket_no' => $ticket_no]);
        $ticket = $stmt->fetch();
        if ($ticket) {
            $this->logActionById($ticket['id'], $user_id, $message, $type);
        }
    }

    // --- ADMIN METHODS (Added in Step 5) ---

    public function getAllTickets($status = null) {
        $query = "SELECT t.*, c.name as category_name, u.full_name, u.matric_no, t.is_anonymous 
                  FROM tickets t 
                  JOIN categories c ON t.category_id = c.id 
                  JOIN users u ON t.user_id = u.id";
        $params = [];
        if ($status) {
            $query .= " WHERE t.status = :status";
            $params[':status'] = $status;
        }
        $query .= " ORDER BY t.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getTicketByNo($ticket_no) {
        $query = "SELECT t.*, c.name as category_name, u.full_name, u.matric_no, u.email 
                  FROM tickets t 
                  JOIN categories c ON t.category_id = c.id 
                  JOIN users u ON t.user_id = u.id 
                  WHERE t.ticket_no = :ticket_no";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':ticket_no' => $ticket_no]);
        $ticket = $stmt->fetch();
        
        if ($ticket && $ticket['is_anonymous']) {
            $ticket['full_name'] = 'Anonymous Student';
            $ticket['matric_no'] = 'N/A';
            $ticket['email'] = 'N/A';
        }
        return $ticket;
    }

    public function getTicketLogs($ticket_id) {
        $query = "SELECT tl.*, u.full_name, u.role 
                  FROM ticket_logs tl 
                  LEFT JOIN users u ON tl.user_id = u.id 
                  WHERE tl.ticket_id = :ticket_id 
                  ORDER BY tl.created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':ticket_id' => $ticket_id]);
        return $stmt->fetchAll();
    }

    public function getTicketLogsByUser($user_id) {
        $query = "SELECT tl.ticket_id, tl.message, tl.action_type, tl.created_at, u.full_name, u.role
                  FROM ticket_logs tl
                  JOIN tickets t ON tl.ticket_id = t.id
                  LEFT JOIN users u ON tl.user_id = u.id
                  WHERE t.user_id = :user_id
                  ORDER BY tl.created_at ASC, tl.id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function updateStatus($ticket_id, $new_status, $user_id) {
        $query = "UPDATE tickets SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([':status' => $new_status, ':id' => $ticket_id])) {
            $this->logActionById($ticket_id, $user_id, "Status changed to <strong>$new_status</strong>.", 'status_change');
            return true;
        }
        return false;
    }

    public function addReply($ticket_id, $user_id, $message) {
        $msg = htmlspecialchars(strip_tags($message));
        $this->logActionById($ticket_id, $user_id, $msg, 'reply');
        return true;
    }

    private function logActionById($ticket_id, $user_id, $message, $type) {
        $query = "INSERT INTO ticket_logs (ticket_id, user_id, message, action_type) VALUES (:ticket_id, :user_id, :message, :action_type)";
        $this->conn->prepare($query)->execute([
            ':ticket_id' => $ticket_id, 
            ':user_id' => $user_id, 
            ':message' => $message, 
            ':action_type' => $type
        ]);
    }
        // Get ticket counts grouped by category (for Pie/Doughnut chart)
    public function getTicketsByCategory() {
        $query = "SELECT c.name, COUNT(t.id) as total 
                  FROM categories c 
                  LEFT JOIN tickets t ON c.id = t.category_id 
                  GROUP BY c.id, c.name 
                  ORDER BY total DESC";
        return $this->conn->query($query)->fetchAll();
    }

    // Get ticket counts grouped by status (for Bar chart)
    public function getTicketsByStatus() {
        $query = "SELECT status, COUNT(*) as total FROM tickets GROUP BY status ORDER BY total DESC";
        return $this->conn->query($query)->fetchAll();
    }
}
?>