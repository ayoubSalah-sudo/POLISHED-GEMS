<?php
require_once __DIR__ . '/BaseController.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('reclamations');
        }

        $this->view('auth/login');
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors = [];

        if (!$email || !$password) {
            $errors[] = 'Email and password are required.';
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->verifyPassword($password, $user['password'])) {
            $errors[] = 'Invalid credentials.';
        }

        if ($errors) {
            $this->view('auth/login', compact('errors', 'email'));
            return;
        }

        // Check if user is banned
        if (!empty($user['is_banned'])) {
            $errors[] = '🚫 Your account has been BANNED. Reason: ' . ($user['ban_reason'] ?? 'Terms violation');
            $this->view('auth/login', compact('errors', 'email'));
            return;
        }

        $this->setUserSession($user);
        $this->redirect('reclamations');
    }

    public function showRegister(): void
    {
        if ($this->isAuthenticated()) {
            $this->redirect('reclamations');
        }

        $this->view('auth/register');
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirmation'] ?? '';
        $errors = [];

        if (!$name || !$email || !$password || !$passwordConfirm) {
            $errors[] = 'All fields are required.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        }

        if ($password !== $passwordConfirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }

        if ($this->userModel->findByEmail($email)) {
            $errors[] = 'Email already registered.';
        }

        if ($errors) {
            $this->view('auth/register', compact('errors', 'name', 'email'));
            return;
        }

        $userId = $this->userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role' => 'student',
        ]);

        $user = $this->userModel->findById($userId);
        $this->setUserSession($user);
        $this->redirect('reclamations');
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        session_start();
        $this->redirect('login');
    }

    private function verifyPassword(string $plain, string $hash): bool
    {
        if (password_verify($plain, $hash)) {
            return true;
        }

        // backward compatibility for SHA2 seeded users
        if (strlen($hash) === 64 && hash('sha256', $plain) === $hash) {
            return true;
        }

        return false;
    }

    private function setUserSession(array $user): void
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
    }

    private function isAuthenticated(): bool
    {
        return !empty($_SESSION['user_id']);
    }
}

