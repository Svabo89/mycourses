<?php
namespace App\Controllers;

/**
 * Base Controller
 * Provides core MVC functionality: model loading, view rendering, redirects, guards
 */
class Controller {

    /**
     * Load a model instance by name
     * @param string|null $name Model name (e.g., 'User' -> UserModel)
     * @return object|null Model instance
     */
    protected function model(?string $name = null) {
        if ($name === null) {
            return null;
        }

        $modelClass = 'App\\Models\\' . ucfirst($name) . 'Model';

        if (!class_exists($modelClass)) {
            throw new \Exception("Model {$modelClass} not found");
        }

        return new $modelClass();
    }

    /**
     * Render a view with data
     * @param array $data Data to pass to view
     * @param string|null $explicitView Override default view path
     * @return void
     */
    protected function view(array $data = [], ?string $explicitView = null): void {
        $viewFile = $explicitView;

        if ($viewFile === null) {
            $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
            $caller = $trace[1] ?? null;

            if ($caller) {
                $class = $caller['class'] ?? '';
                $function = $caller['function'] ?? '';

                $controller = strtolower(str_replace(['App\\Controllers\\', 'Controller'], '', $class));
                $action = $function;

                $viewFile = VIEW_PATH . '/' . $controller . '/' . $action . '.php';
            }
        } else {
            $viewFile = VIEW_PATH . '/' . ltrim($explicitView, '/');
        }

        if (!file_exists($viewFile)) {
            throw new \Exception("View file not found: {$viewFile}");
        }

        extract($data);

        require VIEW_PATH . '/inc/header.php';
        require $viewFile;
        require VIEW_PATH . '/inc/footer.php';
    }

    /**
     * Redirect to a URL
     * @param string $url URL to redirect to
     * @return void
     */
    protected function redirect(string $url): void {
        header("Location: {$url}");
        exit;
    }

    /**
     * Require POST method, or exit with 405
     * @return void
     */
    protected function requirePost(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Method Not Allowed";
            exit;
        }
    }

    /**
     * Guard authentication and optionally check roles
     * @param array $roles Allowed roles (empty = any authenticated user)
     * @return void
     */
    protected function guardAuth(array $roles = []): void {
        if (!isset($_SESSION['username'])) {
            $this->redirect('?controller=user&action=login');
        }

        if (!empty($roles) && !in_array($_SESSION['role'] ?? '', $roles, true)) {
            http_response_code(403);
            echo "Forbidden";
            exit;
        }
    }
}
