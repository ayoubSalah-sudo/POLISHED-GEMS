<?php
require_once __DIR__ . '/BaseController.php';

class ProfileController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        
        $user = [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['name'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role']
        ];
        
        $this->view('profile/index', compact('user'));
    }
    
    public function update(): void
    {
        $this->requireAuth();
        
        // TODO: Implement profile update logic
        // For now, just redirect back
        $this->redirect('profile');
    }
    
    private function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
        }
    }
}

