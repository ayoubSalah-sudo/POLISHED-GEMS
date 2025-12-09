<?php
require_once __DIR__ . '/BaseController.php';

class UserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * List all banned users
     */
    public function bannedUsers(): void
    {
        $this->requireAuth();
        $this->requireRole('admin');

        $bannedUsers = $this->userModel->getBannedUsers();

        $this->view('admin/banned_users', compact('bannedUsers'));
    }

    /**
     * Unban a user
     */
    public function unban(int $id): void
    {
        $this->requireAuth();
        $this->requireRole('admin');

        $this->userModel->update($id, [
            'is_banned' => 0,
            'ban_reason' => null,
            'banned_at' => null
        ]);

        $_SESSION['success'] = 'User has been unbanned successfully!';
        header('Location: ' . url('admin/banned-users'));
        exit;
    }

    private function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . url('login'));
            exit;
        }
    }

    private function requireRole(string $role): void
    {
        $this->requireAuth();
        if (($_SESSION['role'] ?? '') !== $role) {
            http_response_code(403);
            exit('Access denied');
        }
    }
}
