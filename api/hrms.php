<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Session expired. Please log in again.']);
    exit;
}

$currentUser = $_SESSION['user'];
$role = $currentUser['role'];
$userId = (int)$currentUser['id'];
$pdo = getDB();

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

function requireRole($allowed, $currentRole) {
    if (!in_array($currentRole, $allowed)) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => "Permission denied for role: {$currentRole}"]);
        exit;
    }
}

if ($action === 'bootstrap') {
    $clients = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM jobs j WHERE j.client_id = c.id) AS total_jobs FROM clients c ORDER BY c.id DESC")->fetchAll();
    $jobs = $pdo->query("
        SELECT j.*, c.company_name AS client_name, u.full_name AS recruiter_name,
               (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS applicants_count
        FROM jobs j
        LEFT JOIN clients c ON j.client_id = c.id
        LEFT JOIN users u ON j.assigned_recruiter_id = u.id
        ORDER BY j.id DESC
    ")->fetchAll();
    $candidates = $pdo->query("
        SELECT cand.*, u.full_name AS added_by_name
        FROM candidates cand
        LEFT JOIN users u ON cand.added_by = u.id
        ORDER BY cand.id DESC
    ")->fetchAll();
    $applications = $pdo->query("
        SELECT a.*,
               cand.full_name AS candidate_name, cand.email AS candidate_email, cand.phone AS candidate_phone,
               cand.current_role, cand.total_experience, cand.skills, cand.notice_period, cand.expected_ctc,
               j.title AS job_title, c.company_name AS client_name,
               u.full_name AS recruiter_name
        FROM applications a
        JOIN candidates cand ON a.candidate_id = cand.id
        JOIN jobs j ON a.job_id = j.id
        JOIN clients c ON j.client_id = c.id
        LEFT JOIN users u ON a.assigned_to = u.id
        ORDER BY a.updated_at DESC
    ")->fetchAll();
    $productivity = $pdo->query("
        SELECT u.id, u.full_name, u.role, u.email,
               (SELECT COUNT(*) FROM candidates c WHERE c.added_by = u.id) AS cvs_sourced,
               (SELECT COUNT(*) FROM applications a WHERE a.assigned_to = u.id AND a.stage = 'Interview') AS interviews,
               (SELECT COUNT(*) FROM applications a WHERE a.assigned_to = u.id AND a.stage = 'Offer') AS offers,
               (SELECT COUNT(*) FROM applications a WHERE a.assigned_to = u.id AND a.stage = 'Joined') AS joined
        FROM users u
        WHERE u.status = 'active'
        ORDER BY joined DESC, offers DESC, cvs_sourced DESC
    ")->fetchAll();
    $logs = $pdo->query("
        SELECT l.*, u.full_name AS user_name, u.role AS user_role
        FROM activity_logs l
        LEFT JOIN users u ON l.user_id = u.id
        ORDER BY l.id DESC LIMIT 15
    ")->fetchAll();

    if ($role === 'admin') {
        $users = $pdo->query("SELECT id, full_name, email, role, phone, status, last_login, created_at FROM users ORDER BY id ASC")->fetchAll();
    } else {
        $users = $pdo->query("SELECT id, full_name, role FROM users WHERE status = 'active' ORDER BY full_name ASC")->fetchAll();
    }

    echo json_encode([
        'status' => 'success',
        'user' => $currentUser,
        'clients' => $clients,
        'jobs' => $jobs,
        'candidates' => $candidates,
        'applications' => $applications,
        'productivity' => $productivity,
        'logs' => $logs,
        'users' => $users
    ]);
    exit;
}

if ($action === 'add_candidate') {
    $name = trim($input['full_name'] ?? '');
    $email = trim($input['email'] ?? '');
    $phone = trim($input['phone'] ?? '');
    if (!$name || !$email) {
        echo json_encode(['status' => 'error', 'message' => 'Candidate Name and Email are required.']);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO candidates
        (full_name, email, phone, current_role, current_company, total_experience, current_ctc, expected_ctc, notice_period, location, education, skills, summary, work_history, raw_resume_text, source, added_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $name,
        $email,
        $phone ?: 'N/A',
        trim($input['current_role'] ?? ''),
        trim($input['current_company'] ?? ''),
        (float)($input['total_experience'] ?? 0),
        trim($input['current_ctc'] ?? ''),
        trim($input['expected_ctc'] ?? ''),
        trim($input['notice_period'] ?? '30 Days'),
        trim($input['location'] ?? ''),
        trim($input['education'] ?? ''),
        trim($input['skills'] ?? ''),
        trim($input['summary'] ?? ''),
        trim($input['work_history'] ?? ''),
        $input['raw_resume_text'] ?? '',
        trim($input['source'] ?? 'AI CV Parser'),
        $userId
    ]);

    $candId = $pdo->lastInsertId();
    logActivity($pdo, $userId, 'CANDIDATE_ADDED', "Added candidate {$name} ({$input['current_role']}) to MySQL DB");

    if (!empty($input['job_id'])) {
        $jobId = (int)$input['job_id'];
        $score = (int)($input['ai_match_score'] ?? 75);
        $appStmt = $pdo->prepare("INSERT IGNORE INTO applications (candidate_id, job_id, stage, ai_match_score, assigned_to) VALUES (?, ?, 'Sourced', ?, ?)");
        $appStmt->execute([$candId, $jobId, $score, $userId]);
    }

    echo json_encode(['status' => 'success', 'id' => $candId, 'message' => 'Candidate saved to MySQL database.']);
    exit;
}

if ($action === 'delete_candidate') {
    requireRole(['admin', 'manager'], $role);
    $id = (int)($input['id'] ?? 0);
    $pdo->prepare("DELETE FROM candidates WHERE id = ?")->execute([$id]);
    logActivity($pdo, $userId, 'CANDIDATE_DELETED', "Deleted candidate ID #{$id}");
    echo json_encode(['status' => 'success', 'message' => 'Candidate deleted.']);
    exit;
}

if ($action === 'assign_pipeline') {
    $candId = (int)($input['candidate_id'] ?? 0);
    $jobId = (int)($input['job_id'] ?? 0);
    $stage = $input['stage'] ?? 'Sourced';
    $score = (int)($input['ai_match_score'] ?? 0);
    $notes = trim($input['recruiter_notes'] ?? 'Shortlisted via AI Matcher');

    if (!$candId || !$jobId) {
        echo json_encode(['status' => 'error', 'message' => 'Candidate and Job Opening are required.']);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO applications (candidate_id, job_id, stage, ai_match_score, recruiter_notes, assigned_to)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE stage = VALUES(stage), ai_match_score = VALUES(ai_match_score), recruiter_notes = VALUES(recruiter_notes), assigned_to = VALUES(assigned_to)
    ");
    $stmt->execute([$candId, $jobId, $stage, $score, $notes, $userId]);
    logActivity($pdo, $userId, 'PIPELINE_ASSIGN', "Assigned Candidate #{$candId} to Job #{$jobId} ({$stage})");

    echo json_encode(['status' => 'success', 'message' => "Candidate added to {$stage} pipeline."]);
    exit;
}

if ($action === 'update_stage') {
    $appId = (int)($input['id'] ?? 0);
    $stage = $input['stage'] ?? '';
    $validStages = ['Sourced', 'Screening', 'Interview', 'Offer', 'Joined', 'Rejected'];
    if (!$appId || !in_array($stage, $validStages)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid stage or application ID.']);
        exit;
    }
    $stmt = $pdo->prepare("UPDATE applications SET stage = ? WHERE id = ?");
    $stmt->execute([$stage, $appId]);
    logActivity($pdo, $userId, 'STAGE_MOVE', "Updated Application #{$appId} stage to {$stage}");
    echo json_encode(['status' => 'success', 'message' => "Stage updated to {$stage}."]);
    exit;
}

if ($action === 'add_client') {
    requireRole(['admin', 'manager'], $role);
    $company = trim($input['company_name'] ?? '');
    if (!$company) {
        echo json_encode(['status' => 'error', 'message' => 'Company name is required.']);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO clients (company_name, industry, contact_person, contact_email, contact_phone, city, fee_percentage, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $company,
        trim($input['industry'] ?? 'IT / Corporate'),
        trim($input['contact_person'] ?? ''),
        trim($input['contact_email'] ?? ''),
        trim($input['contact_phone'] ?? ''),
        trim($input['city'] ?? 'NCR'),
        (float)($input['fee_percentage'] ?? 8.33),
        $userId
    ]);
    logActivity($pdo, $userId, 'CLIENT_ADDED', "Added new client: {$company}");
    echo json_encode(['status' => 'success', 'message' => 'Client added to MySQL database.']);
    exit;
}

if ($action === 'add_job') {
    requireRole(['admin', 'manager'], $role);
    $title = trim($input['title'] ?? '');
    $clientId = (int)($input['client_id'] ?? 0);
    if (!$title || !$clientId) {
        echo json_encode(['status' => 'error', 'message' => 'Job Title and Client are required.']);
        exit;
    }
    $stmt = $pdo->prepare("
        INSERT INTO jobs (client_id, title, department, location, min_exp, max_exp, salary_range, openings_count, required_skills, jd_description, assigned_recruiter_id, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $clientId,
        $title,
        trim($input['department'] ?? 'General'),
        trim($input['location'] ?? 'Noida / Hybrid'),
        (float)($input['min_exp'] ?? 1),
        (float)($input['max_exp'] ?? 5),
        trim($input['salary_range'] ?? 'Competitive'),
        (int)($input['openings_count'] ?? 1),
        trim($input['required_skills'] ?? ''),
        trim($input['jd_description'] ?? ''),
        !empty($input['assigned_recruiter_id']) ? (int)$input['assigned_recruiter_id'] : $userId,
        $input['status'] ?? 'open'
    ]);
    logActivity($pdo, $userId, 'JOB_CREATED', "Published Job Opening: {$title}");
    echo json_encode(['status' => 'success', 'message' => 'Job Opening created in MySQL database.']);
    exit;
}

if ($action === 'add_user') {
    requireRole(['admin'], $role);
    $fullName = trim($input['full_name'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    $newRole = $input['role'] ?? 'recruiter';
    $phone = trim($input['phone'] ?? '');

    if (!$fullName || !$email || !$password) {
        echo json_encode(['status' => 'error', 'message' => 'Name, email, and password are required.']);
        exit;
    }

    if (!in_array($newRole, ['admin', 'manager', 'recruiter'])) {
        $newRole = 'recruiter';
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    try {
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role, phone, status) VALUES (?, ?, ?, ?, ?, 'active')");
        $stmt->execute([$fullName, $email, $hash, $newRole, $phone]);
        logActivity($pdo, $userId, 'USER_CREATED', "Admin created user {$fullName} with role {$newRole}");
        echo json_encode(['status' => 'success', 'message' => "User {$fullName} ({$newRole}) created."]);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Email already exists or DB error.']);
    }
    exit;
}

if ($action === 'toggle_user_status') {
    requireRole(['admin'], $role);
    $targetId = (int)($input['id'] ?? 0);
    if ($targetId === $userId) {
        echo json_encode(['status' => 'error', 'message' => 'You cannot deactivate your own Admin account.']);
        exit;
    }
    $stmt = $pdo->prepare("UPDATE users SET status = IF(status='active', 'inactive', 'active') WHERE id = ?");
    $stmt->execute([$targetId]);
    logActivity($pdo, $userId, 'USER_STATUS', "Toggled active status for User ID #{$targetId}");
    echo json_encode(['status' => 'success', 'message' => 'User account status updated.']);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Unknown API action.']);
