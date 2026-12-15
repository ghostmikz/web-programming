<?php
class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $viewFile = __DIR__ . "/../Client/Pages/$view.php";
        require __DIR__ . '/../Client/Pages/layout/main.php';
    }

    protected function json(array $data): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    protected function redirect(string $route, array $params = []): void
    {
        header('Location: ' . App::url($route, $params));
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function requirePost(): void
    {
        if (!$this->isPost() || !Csrf::check($_POST['csrf'] ?? '')) {
            http_response_code(400);
            $this->flash('error', 'Хүсэлт буруу байна. Хуудсаа дахин ачаалж оролдоно уу.');
            $this->redirect('home');
        }
    }

    protected function requireMember(): array
    {
        if (!Auth::isMember()) {
            $this->flash('error', 'Энэ үйлдлийг хийхийн тулд гишүүнээр нэвтэрнэ үү.');
            $this->redirect('login');
        }
        return Auth::user();
    }

    protected function requireStaff(string $role = 'worker'): array
    {
        if (!Auth::isStaff($role)) {
            $this->flash('error', 'Ажилтны эрхээр нэвтэрнэ үү.');
            $this->redirect('login', ['as' => 'staff']);
        }
        return Auth::user();
    }
}
