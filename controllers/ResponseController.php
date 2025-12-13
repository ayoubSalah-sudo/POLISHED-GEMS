<?php
require_once __DIR__ . '/BaseController.php';

class ResponseController extends Controller
{
    private Response $responseModel;
    private Reclamation $reclamationModel;

    public function __construct()
    {
        $this->responseModel = new Response();
        $this->reclamationModel = new Reclamation();
    }

    public function store(int $reclamation_id): void
    {
        $this->requireAdmin();
        $reclamation = $this->reclamationModel->findById($reclamation_id);

        if (!$reclamation) {
            http_response_code(404);
            exit('Reclamation not found');
        }

        $this->responseModel->create([
            'reclamation_id' => $reclamation_id,
            'user_id' => $_SESSION['user_id'],
            'content' => trim($_POST['content']),
        ]);

        $this->reclamationModel->update($reclamation_id, [
            'section_id' => $reclamation['section_id'],
            'title' => $reclamation['title'],
            'content' => $reclamation['content'],
            'status' => $_POST['status'] ?? 'in_progress',
        ]);

        $this->redirect('reclamations/' . $reclamation_id);
    }

    public function edit(int $id): void
    {
        $this->requireAdmin();
        $response = $this->responseModel->findById($id);
        if (!$response) {
            http_response_code(404);
            exit('Response not found');
        }

        $this->view('responses/edit', compact('response'));
    }

    public function update(int $id): void
    {
        $this->requireAdmin();
        $response = $this->responseModel->findById($id);
        if (!$response) {
            http_response_code(404);
            exit('Response not found');
        }

        $this->responseModel->update($id, [
            'content' => trim($_POST['content']),
        ]);

        $this->redirect('reclamations/' . $response['reclamation_id']);
    }

    public function destroy(int $id): void
    {
        $this->requireAdmin();
        $response = $this->responseModel->findById($id);
        if (!$response) {
            http_response_code(404);
            exit('Response not found');
        }

        $this->responseModel->delete($id);
        $this->redirect('reclamations/' . $response['reclamation_id']);
    }

    private function requireAdmin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
        }

        if (($_SESSION['role'] ?? null) !== 'admin') {
            http_response_code(403);
            exit('Admins only');
        }
    }
}

