<?php
require_once __DIR__ . '/BaseController.php';

class DashboardController extends Controller
{
    private Reclamation $reclamationModel;

    public function __construct()
    {
        $this->reclamationModel = new Reclamation();
    }

    public function index(): void
    {
        $this->requireRole('admin');

        $stats = [
            'total' => $this->reclamationModel->count(),
            'by_status' => $this->reclamationModel->countByStatus(),
            'by_section' => $this->reclamationModel->countBySection()
        ];

        $this->view('admin/dashboard', compact('stats'));
    }

    private function requireRole(string $role): void
    {
        if (($_SESSION['role'] ?? null) !== $role) {
            http_response_code(403);
            exit('Access denied');
        }
    }
}

