<?php
require_once __DIR__ . '/BaseController.php';

class SettingsController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        
        $settings = [
            'language' => $_SESSION['lang'] ?? 'en',
            'notifications' => true,
            'theme' => 'dark'
        ];
        
        $this->view('settings/index', compact('settings'));
    }
    
    public function update(): void
    {
        $this->requireAuth();
        
        // TODO: Implement settings update logic
        // For now, just redirect back
        $this->redirect('settings');
    }
    
    private function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
        }
    }
}

