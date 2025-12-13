<?php
require_once __DIR__ . '/BaseController.php';

class ReclamationController extends Controller
{
    private Reclamation $reclamationModel;
    private Response $responseModel;

    public function __construct()
    {
        $this->reclamationModel = new Reclamation();
        $this->responseModel = new Response();
    }

    public function index(): void
    {
        $this->requireAuth();

        $filters = [];
        if (!empty($_GET['section_id'])) {
            $filters['section_id'] = (int)$_GET['section_id'];
        }

        if (!empty($_GET['status'])) {
            $filters['status'] = $_GET['status'];
        }

        if (!empty($_GET['search'])) {
            $filters['search'] = trim($_GET['search']);
        }

        if ($this->currentRole() === 'student') {
            $filters['user_id'] = $this->currentUserId();
        }

        $reclamations = $this->reclamationModel->findAll($filters);
        $sections = $this->reclamationModel->getSections();

        $this->view('reclamations/index', compact('reclamations', 'sections'));
    }

    public function show(int $id): void
    {
        $this->requireAuth();

        $reclamation = $this->reclamationModel->findById($id);
        if (!$reclamation) {
            http_response_code(404);
            exit('Reclamation not found');
        }

        $this->authorizeView($reclamation['user_id']);

        $responses = $this->responseModel->findByReclamationId($id);

        $this->view('reclamations/show', compact('reclamation', 'responses'));
    }

    public function create(): void
    {
        $this->requireRole('student');
        $sections = $this->reclamationModel->getSections();
        $this->view('reclamations/create', compact('sections'));
    }

    public function store(): void
    {
        $this->requireRole('student');

        // Handle file upload
        $attachment = null;
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['attachment'];
            $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            $maxSize = 5 * 1024 * 1024; // 5MB

            if (!in_array($file['type'], $allowedTypes)) {
                $_SESSION['errors'] = ['Invalid file type. Allowed: JPG, PNG, PDF, DOCX'];
                $_SESSION['old'] = $_POST;
                $this->redirect('reclamations/create');
            }

            if ($file['size'] > $maxSize) {
                $_SESSION['errors'] = ['File size exceeds 5MB limit'];
                $_SESSION['old'] = $_POST;
                $this->redirect('reclamations/create');
            }

            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('reclamation_') . '_' . time() . '.' . $extension;
            // Create uploads directory if it doesn't exist
            $uploadDir = __DIR__ . '/../views/uploads/reclamations/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $uploadPath = $uploadDir . $filename;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $attachment = $filename;
            }
        }

        $data = [
            'user_id' => $this->currentUserId(),
            'section_id' => (int)$_POST['section_id'],
            'title' => trim(strip_tags($_POST['title'])),
            'content' => trim(strip_tags($_POST['content'])),
            'priority' => $_POST['priority'] ?? 'medium',
            'attachment' => $attachment,
            'status' => 'open',
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect('reclamations/create');
        }

        // ========== PROFANITY CHECK ==========
        require_once __DIR__ . '/../models/libraries/ProfanityFilter.php';
        $profanityFilter = new ProfanityFilter();
        
        $textToCheck = $data['title'] . ' ' . $data['content'];
        if ($profanityFilter->containsProfanity($textToCheck)) {
            // Get detected words
            $detectedWords = $profanityFilter->getDetectedWords($textToCheck);
            
            // BAN THE USER
            require_once __DIR__ . '/../models/User.php';
            $userModel = new User();
            $userId = $this->currentUserId();
            $banReason = 'Use of inappropriate language: ' . implode(', ', $detectedWords);
            
            // Update user to banned status
            $userModel->update($userId, [
                'is_banned' => 1,
                'ban_reason' => $banReason
            ]);
            
            // Log them out
            session_destroy();
            
            // Redirect to login with error message
            session_start();
            $_SESSION['errors'] = ['🚫 YOUR ACCOUNT HAS BEEN BANNED! Reason: Use of vulgar language is strictly prohibited.'];
            header('Location: ' . url('login'));
            exit;
        }
        // ========================================


        $reclamationId = $this->reclamationModel->create($data);
        $reclamation = $this->reclamationModel->findById($reclamationId) ?? $data;

        // Compose a professional email notification for the admin
        $to = 'salahayoub475@gmail.com';
        $subject = 'Nouvelle réclamation | ' . $data['title'];

        $studentName = $_SESSION['name'] ?? 'Étudiant (non identifié)';
        $studentEmail = $_SESSION['email'] ?? 'Non renseigné';
        $sectionName = $reclamation['section_name'] ?? ('Section #' . $data['section_id']);
        $reclamationUrl = url('reclamations/' . $reclamationId);

        // Start output buffering to capture the HTML view
        ob_start();
        include __DIR__ . '/../views/emails/new_reclamation.php';
        $message = ob_get_clean();

        // Utilise le helper générique d'envoi d'e‑mail avec le flag HTML à true
        send_email($to, $subject, $message, true);

        $this->redirect('reclamations');
    }


    public function edit(int $id): void
    {
        $this->requireAuth();

        $reclamation = $this->reclamationModel->findById($id);
        if (!$reclamation) {
            http_response_code(404);
            exit('Reclamation not found');
        }

        $this->authorizeOwner($reclamation['user_id']);

        $sections = $this->reclamationModel->getSections();

        $this->view('reclamations/edit', compact('reclamation', 'sections'));
    }

    public function update(int $id): void
    {
        $this->requireAuth();

        $reclamation = $this->reclamationModel->findById($id);
        if (!$reclamation) {
            http_response_code(404);
            exit('Reclamation not found');
        }

        $this->authorizeOwner($reclamation['user_id']);

        $data = [
            'section_id' => (int)$_POST['section_id'],
            'title' => trim(strip_tags($_POST['title'])),
            'content' => trim(strip_tags($_POST['content'])),
            'priority' => $_POST['priority'] ?? $reclamation['priority'],
            'status' => $_POST['status'] ?? $reclamation['status'],
        ];

        $errors = $this->validate($data);
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $this->redirect('reclamations/' . $id . '/edit');
        }

        $this->reclamationModel->update($id, $data);

        $this->redirect('reclamations/' . $id);
    }

    private function validate(array $data): array
    {
        $errors = [];

        if (empty($data['title']) || strlen($data['title']) < 5 || strlen($data['title']) > 150) {
            $errors[] = "Title must be between 5 and 150 characters.";
        }

        if (empty($data['content']) || strlen($data['content']) < 20) {
            $errors[] = "Content must be at least 20 characters.";
        }

        if (empty($data['section_id'])) {
            $errors[] = "Please select a valid section.";
        }

        return $errors;
    }

    public function destroy(int $id): void
    {
        $this->requireAuth();

        $reclamation = $this->reclamationModel->findById($id);
        if (!$reclamation) {
            http_response_code(404);
            exit('Reclamation not found');
        }

        $this->authorizeOwner($reclamation['user_id'], true);

        $this->reclamationModel->delete($id);

        $this->redirect('reclamations');
    }

    public function toggleVisibility(int $id): void
    {
        $this->requireRole('admin');

        $reclamation = $this->reclamationModel->findById($id);
        if (!$reclamation) {
            http_response_code(404);
            exit('Reclamation not found');
        }

        // Toggle the is_hidden status
        $newStatus = $reclamation['is_hidden'] ? 0 : 1;
        $this->reclamationModel->update($id, ['is_hidden' => $newStatus]);
        
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('reclamations')));
        exit;
    }

    /**
     * Display analytics dashboard
     */
    public function dashboard(): void
    {
        $this->requireAuth();
        $this->requireRole('admin');

        // Get all reclamations
        $allReclamations = $this->reclamationModel->findAll();

        // Calculate statistics
        $stats = [
            'total' => count($allReclamations),
            'open' => 0,
            'in_progress' => 0,
            'resolved' => 0,
            'urgent' => 0,
            'high' => 0,
            'medium' => 0,
            'low' => 0,
        ];

        $sectionStats = [];
        $monthlyStats = [];
        
        foreach ($allReclamations as $rec) {
            // Status count
            if ($rec['status'] === 'open') $stats['open']++;
            elseif ($rec['status'] === 'in_progress') $stats['in_progress']++;
            elseif ($rec['status'] === 'resolved') $stats['resolved']++;
            
            // Priority count
            $priority = $rec['priority'] ?? 'medium';
            if (isset($stats[$priority])) $stats[$priority]++;
            
            // Section stats
            $sectionName = $rec['section_name'] ?? 'Unknown';
            if (!isset($sectionStats[$sectionName])) {
                $sectionStats[$sectionName] = 0;
            }
            $sectionStats[$sectionName]++;
            
            // Monthly stats
            $month = date('Y-m', strtotime($rec['created_at']));
            if (!isset($monthlyStats[$month])) {
                $monthlyStats[$month] = 0;
            }
            $monthlyStats[$month]++;
        }

        // Sort sections by count
        arsort($sectionStats);
        
        // Get last 6 months for chart
        ksort($monthlyStats);
        $monthlyStats = array_slice($monthlyStats, -6, 6, true);

        $this->view('dashboard/analytics', compact('stats', 'sectionStats', 'monthlyStats'));
    }

    private function requireAuth(): void
    {
        if (!$this->currentUserId()) {
            $this->redirect('login');
        }
    }

    private function requireRole(string $role): void
    {
        $this->requireAuth();

        if ($this->currentRole() !== $role) {
            http_response_code(403);
            exit('Access denied');
        }
    }

    private function authorizeView(int $ownerId): void
    {
        if ($this->currentRole() === 'admin') {
            return;
        }

        if ($this->currentUserId() !== $ownerId) {
            http_response_code(403);
            exit('Access denied');
        }
    }

    private function authorizeOwner(int $ownerId, bool $allowAdmin = false): void
    {
        if ($allowAdmin && $this->currentRole() === 'admin') {
            return;
        }

        if ($this->currentUserId() !== $ownerId) {
            http_response_code(403);
            exit('Access denied');
        }
    }

    private function currentUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    private function currentRole(): ?string
    {
        return $_SESSION['role'] ?? null;
    }
}
